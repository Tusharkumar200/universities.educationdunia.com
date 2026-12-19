<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SeoLinkRel
{
    /**
     * Keep internal links dofollow and mark external links nofollow.
     *
     * The rule is applied to the rendered frontend html, so menus, widgets,
     * footer social icons and blog / page content written in the editor all
     * end up with the same rel attributes.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (!$this->shouldRewrite($request, $response)) {
            return $response;
        }

        $response->setContent(applyLinkRel($response->getContent()));

        return $response;
    }

    /**
     * Only full html pages of the frontend are rewritten.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $response
     * @return bool
     */
    protected function shouldRewrite(Request $request, $response)
    {
        // the admin panel and the installer keep their markup untouched
        if ($request->is(getAdminPrefix() . '*') || $request->is('install*')) {
            return false;
        }

        if ($request->ajax() || $request->wantsJson()) {
            return false;
        }

        // leaves json, redirect, streamed and file downloads alone
        if (!$response instanceof Response) {
            return false;
        }

        return strpos((string) $response->headers->get('Content-Type'), 'text/html') !== false;
    }
}
