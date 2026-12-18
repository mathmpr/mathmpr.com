<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;

class SitemapTemplateTest extends TestCase
{
    public function test_sitemap_compiles_with_production_php_short_tags_enabled(): void
    {
        $root = dirname(__DIR__, 2);
        $script = <<<'PHP'
require $argv[1];
$compiler = new Illuminate\View\Compilers\BladeCompiler(new Illuminate\Filesystem\Filesystem(), sys_get_temp_dir());
$compiled = $compiler->compileString(file_get_contents($argv[2]));
token_get_all($compiled, TOKEN_PARSE);
echo 'Compiled PHP syntax is valid';
PHP;
        $process = new Process([PHP_BINARY, '-d', 'short_open_tag=1', '-r', $script,
            $root.'/vendor/autoload.php', $root.'/resources/views/web/frontend/sitemap.blade.php']);
        $process->run();

        $this->assertTrue($process->isSuccessful(), $process->getErrorOutput());
        $this->assertSame('Compiled PHP syntax is valid', $process->getOutput());
    }
}
