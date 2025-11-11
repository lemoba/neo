<?php declare(strict_types=1);

namespace Neo\Framework\Tests\ErrorHandler;

use Exception;
use Neo\Framework\ErrorHandler\DetailedErrorHandler;
use PHPUnit\Framework\TestCase;

final class DetailedErrorHandlerTest extends TestCase
{
    public function testHandleSet500StatusCode(): void
    {
        $handler = new DetailedErrorHandler();
        $exception = new Exception("Status test");

        ob_start();
        $handler->handle($exception);
        ob_end_clean();

        $this->assertSame(500, http_response_code());
    }
}