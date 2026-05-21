<?php

declare(strict_types=1);

namespace Wazum\SlugCascadeContracts;

use Psr\EventDispatcher\StoppableEventInterface;

interface SlugCascadeEvent extends StoppableEventInterface
{
    public function getPageId(): int;

    public function getOldParentSlug(): string;

    public function getNewParentSlug(): string;

    public function getCorrelationId(): string;

    public function deferCascade(): void;
}
