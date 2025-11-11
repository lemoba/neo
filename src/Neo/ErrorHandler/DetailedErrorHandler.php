<?php declare(strict_types=1);

namespace Neo\Framework\ErrorHandler;

use ErrorException;
use Neo\Framework\ErrorHandler\Contracts\ErrorHandler;
use Neo\Framework\ErrorHandler\Formatters\HtmlErrorFormatter;
use Throwable;

final class DetailedErrorHandler implements ErrorHandler
{
    public function __construct(private readonly HtmlErrorFormatter $formatter = new HtmlErrorFormatter())
    {

    }

    public function handle(Throwable $throwable): void
    {
        http_response_code(500);
        echo $this->formatter->format($throwable);
    }

    public function register(): void
    {
        set_exception_handler($this->handle(...));

        set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
            throw new ErrorException($message, $severity, $severity, $file, $line);
        });

        register_shutdown_function(function () {
            $error = error_get_last();

            if ($error !== null && $this->isFatalError($error['type'])) {
                $this->handlerFatalError($error);
            }
        });
    }

    private function handlerFatalError(array $error): void
    {
        http_response_code(500);
        echo $this->formatter->formatFatalError($error);
    }

    private function isFatalError(int $type): bool
    {
        return in_array($type, [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true);
    }
}