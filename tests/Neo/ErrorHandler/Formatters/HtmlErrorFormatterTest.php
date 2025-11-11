<?php declare(strict_types=1);

namespace Neo\Framework\Tests\ErrorHandler\Formatters;

use Exception;
use Neo\Framework\ErrorHandler\Formatters\HtmlErrorFormatter;
use PHPUnit\Framework\TestCase;

final class HtmlErrorFormatterTest extends TestCase
{
    public function testFormatIncludeBacktrace(): void
    {
        $formatter = new HtmlErrorFormatter();
        $exception = new Exception("Backtrace test");

        $html = $formatter->format($exception);

        $this->assertStringContainsString("Backtrace", $html);
    }
}