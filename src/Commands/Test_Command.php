<?php

declare(strict_types=1);

namespace Vigihdev\WpCliTest\Commands;

use WP_CLI;
use WP_CLI_Command;

final class Test_Command extends WP_CLI_Command
{
    /**
     *
     * ## EXAMPLES
     * 
     *   wp test
     *
     * @param array $args
     * @param array $assoc_args
     */
    public function __invoke(array $args, array $assoc_args): void
    {
        WP_CLI::success(
            sprintf('Execute Command from class %s', self::class)
        );
    }
}
