<?php

declare(strict_types=1);

namespace B13\Listelements\Tests\Functional\Backend;

/*
 * This file is part of TYPO3 CMS-extension listelements by b13.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

use PHPUnit\Framework\Attributes\Test;
use Psr\EventDispatcher\EventDispatcherInterface;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Backend\View\Event\PageContentPreviewRenderingEvent;
use TYPO3\CMS\Backend\View\PageLayoutContext;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Context\WorkspaceAspect;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Domain\Persistence\RecordIdentityMap;
use TYPO3\CMS\Core\Domain\RecordFactory;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

class PreviewTest extends FunctionalTestCase
{
    /**
     * @var non-empty-string[]
     */
    protected array $coreExtensionsToLoad = ['core', 'workspaces', 'fluid_styled_content'];

    /**
     * @var non-empty-string[]
     */
    protected array $testExtensionsToLoad = [
        'listelements',
        'listelements_example',
    ];

    #[Test]
    public function filesAreRenderedInWorkspace(): void
    {
        self::assertSame(
            'changed-files[image ws][asset ws] added-file[added ws] deleted-file other-workspace[other live] new-item[new ws]',
            $this->renderPreview(1)
        );
    }

    #[Test]
    public function workspaceFilesAreNotRenderedInNonWorkspace(): void
    {
        self::assertSame(
            'changed-files[image live][asset live] added-file deleted-file[deleted live] other-workspace[other live] deleted-item[item live]',
            $this->renderPreview(0)
        );
    }

    protected function renderPreview(int $workspaceId): string
    {
        $this->importCSVDataSet(__DIR__ . '/../Fixture/be_users.csv');
        $this->importCSVDataSet(__DIR__ . '/../Fixture/workspace_files.csv');
        $this->setUpBackendUser(1)->setWorkspace($workspaceId);
        $this->get(Context::class)->setAspect('workspace', new WorkspaceAspect($workspaceId));
        $request = (new ServerRequest('http://localhost/typo3/'))
            ->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_BE);
        // the core only overlays file references if there is a backend request
        $GLOBALS['TYPO3_REQUEST'] = $request;

        $pageLayoutContext = self::createStub(PageLayoutContext::class);
        $pageLayoutContext->method('getCurrentRequest')->willReturn($request);
        $pageLayoutContext->method('getRecordIdentityMap')->willReturn(new RecordIdentityMap());
        $record = BackendUtility::getRecordWSOL('tt_content', 1);
        if ((new Typo3Version())->getMajorVersion() > 13) {
            $record = $this->get(RecordFactory::class)->createResolvedRecordFromDatabaseRow('tt_content', $record);
        }
        $event = $this->get(EventDispatcherInterface::class)->dispatch(
            new PageContentPreviewRenderingEvent('tt_content', 'header', $record, $pageLayoutContext)
        );
        return trim((string)$event->getPreviewContent());
    }
}
