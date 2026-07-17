<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LastTask
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        /*
        |--------------------------------------------------------------------------
        | Old Laravel 5 lastTask middleware compatibility
        |--------------------------------------------------------------------------
        |
        | This middleware is used on topic/task routes.
        | It stores the current topic/task URL information in session so the app
        | can remember the learner's last opened task.
        |
        */

        if ($request->route()) {
            $topicId = $request->route('topicId');
            $taskId = $request->route('taskId');

            if (!empty($topicId)) {
                session(['last_topic_id' => $topicId]);
            }

            if (!empty($taskId)) {
                session(['last_task_id' => $taskId]);
            }

            session(['last_task_url' => $request->fullUrl()]);
        }

        return $next($request);
    }
}
