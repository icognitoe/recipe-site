<?php

namespace Config;

class Paths
{
    /**
     * System directory
     * One level up from app/Config/ = project root, then into system/
     */
    public string $systemDirectory = __DIR__ . '/../../system';

    /**
     * Application directory
     */
    public string $appDirectory = __DIR__ . '/..';

    /**
     * Writable directory
     */
    public string $writableDirectory = __DIR__ . '/../../writable';

    /**
     * Tests directory
     */
    public string $testsDirectory = __DIR__ . '/../../tests';

    /**
     * View directory
     */
    public string $viewDirectory = __DIR__ . '/../Views';
}