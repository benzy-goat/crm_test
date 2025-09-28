<?php
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;


return Application::configure(basePath: dirname(__DIR__))
->withRouting(
web: __DIR__ . '/../routes/web.php',
api: __DIR__.'/../routes/api.php',
commands: __DIR__ . '/../routes/console.php',
health: '/up',
)
->withMiddleware(function (Middleware $middleware): void {
$middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

$middleware->web(append: [
HandleAppearance::class,
HandleInertiaRequests::class,
AddLinkHeadersForPreloadedAssets::class,
]);
$middleware->alias([
'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
]);
})
->withExceptions(function (Exceptions $exceptions) {

// Handle 404 Not Found errors (e.g., a resource doesn't exist).
//$exceptions->render(function (NotFoundHttpException $e, Request $request) {
//     if ($request->expectsJson()) {
//return response()->json([
//'message' => 'Resource not found.',
//'status' => 'error'
//], Response::HTTP_NOT_FOUND);
//}
//});
//
//// Handle 401 Unauthorized errors.
//$exceptions->render(function (AuthenticationException $e, Request $request) {
//if ($request->expectsJson()) {
//return response()->json([
//'message' => 'Unauthenticated.',
//'status' => 'error'
//], Response::HTTP_UNAUTHORIZED);
//}
//});
//
//// Handle 403 Forbidden errors.
//$exceptions->render(function (UnauthorizedException $e, Request $request) {
//if ($request->expectsJson()) {
//return response()->json([
//'message' => 'Forbidden. You do not have permission to perform this action.',
//'status' => 'error'
//], Response::HTTP_FORBIDDEN);
//}
//});
//
//// Handle validation errors (422 Unprocessable Content).
//$exceptions->render(function (ValidationException $e, Request $request) {
//if ($request->expectsJson()) {
//return response()->json([
//'message' => 'Validation error.',
//'errors' => $e->errors(),
//'status' => 'error'
//], Response::HTTP_UNPROCESSABLE_ENTITY);
//}
//});
//
// //Handle generic 500 Internal Server Errors.
//$exceptions->render(function (Throwable $e, Request $request) {
//if ($request->expectsJson()) {
//return response()->json([
//'message' => 'Something goes wrong.',
//'status' => 'error'
//], Response::HTTP_INTERNAL_SERVER_ERROR);
//}
//});
//


})->create();


// handle error with customize error message and status code
//$exceptions->render(function (NotFoundHttpException $e, Request $request) {
//    return response()->json([
//        'message' => 'Sorry, the requested resource was not found.',
//        'error' => class_basename($e->getMessage()) . ' not found'
//    ], 404);
//});
