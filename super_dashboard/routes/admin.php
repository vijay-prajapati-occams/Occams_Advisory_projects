<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Dashboard routes (prefix /admin, name admin.*, middleware: central + auth + active)
|--------------------------------------------------------------------------
| Each module keeps its routes in routes/admin/<module>.php.
| Nested {agency}/{child} bindings are scoped, so a child record that belongs to a
| different agency than the one in the URL is a 404 – never a cross-tenant read.
*/
Route::scopeBindings()->group(function (): void {
    foreach (glob(__DIR__.'/admin/*.php') as $file) {
        require $file;
    }
});
