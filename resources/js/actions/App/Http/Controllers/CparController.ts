import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\CparController::index
* @see app/Http/Controllers/CparController.php:29
* @route '/cpar'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/cpar',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\CparController::index
* @see app/Http/Controllers/CparController.php:29
* @route '/cpar'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CparController::index
* @see app/Http/Controllers/CparController.php:29
* @route '/cpar'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CparController::index
* @see app/Http/Controllers/CparController.php:29
* @route '/cpar'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\CparController::index
* @see app/Http/Controllers/CparController.php:29
* @route '/cpar'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CparController::index
* @see app/Http/Controllers/CparController.php:29
* @route '/cpar'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CparController::index
* @see app/Http/Controllers/CparController.php:29
* @route '/cpar'
*/
indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

index.form = indexForm

/**
* @see \App\Http\Controllers\CparController::create
* @see app/Http/Controllers/CparController.php:94
* @route '/cpar/create'
*/
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/cpar/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\CparController::create
* @see app/Http/Controllers/CparController.php:94
* @route '/cpar/create'
*/
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CparController::create
* @see app/Http/Controllers/CparController.php:94
* @route '/cpar/create'
*/
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CparController::create
* @see app/Http/Controllers/CparController.php:94
* @route '/cpar/create'
*/
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\CparController::create
* @see app/Http/Controllers/CparController.php:94
* @route '/cpar/create'
*/
const createForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CparController::create
* @see app/Http/Controllers/CparController.php:94
* @route '/cpar/create'
*/
createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CparController::create
* @see app/Http/Controllers/CparController.php:94
* @route '/cpar/create'
*/
createForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

create.form = createForm

/**
* @see \App\Http\Controllers\CparController::store
* @see app/Http/Controllers/CparController.php:107
* @route '/cpar'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/cpar',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\CparController::store
* @see app/Http/Controllers/CparController.php:107
* @route '/cpar'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CparController::store
* @see app/Http/Controllers/CparController.php:107
* @route '/cpar'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CparController::store
* @see app/Http/Controllers/CparController.php:107
* @route '/cpar'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CparController::store
* @see app/Http/Controllers/CparController.php:107
* @route '/cpar'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Http\Controllers\CparController::show
* @see app/Http/Controllers/CparController.php:125
* @route '/cpar/{cpar}'
*/
export const show = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/cpar/{cpar}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\CparController::show
* @see app/Http/Controllers/CparController.php:125
* @route '/cpar/{cpar}'
*/
show.url = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { cpar: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { cpar: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            cpar: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        cpar: typeof args.cpar === 'object'
        ? args.cpar.id
        : args.cpar,
    }

    return show.definition.url
            .replace('{cpar}', parsedArgs.cpar.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\CparController::show
* @see app/Http/Controllers/CparController.php:125
* @route '/cpar/{cpar}'
*/
show.get = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CparController::show
* @see app/Http/Controllers/CparController.php:125
* @route '/cpar/{cpar}'
*/
show.head = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\CparController::show
* @see app/Http/Controllers/CparController.php:125
* @route '/cpar/{cpar}'
*/
const showForm = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CparController::show
* @see app/Http/Controllers/CparController.php:125
* @route '/cpar/{cpar}'
*/
showForm.get = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CparController::show
* @see app/Http/Controllers/CparController.php:125
* @route '/cpar/{cpar}'
*/
showForm.head = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

show.form = showForm

/**
* @see \App\Http\Controllers\CparController::edit
* @see app/Http/Controllers/CparController.php:147
* @route '/cpar/{cpar}/edit'
*/
export const edit = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/cpar/{cpar}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\CparController::edit
* @see app/Http/Controllers/CparController.php:147
* @route '/cpar/{cpar}/edit'
*/
edit.url = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { cpar: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { cpar: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            cpar: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        cpar: typeof args.cpar === 'object'
        ? args.cpar.id
        : args.cpar,
    }

    return edit.definition.url
            .replace('{cpar}', parsedArgs.cpar.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\CparController::edit
* @see app/Http/Controllers/CparController.php:147
* @route '/cpar/{cpar}/edit'
*/
edit.get = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CparController::edit
* @see app/Http/Controllers/CparController.php:147
* @route '/cpar/{cpar}/edit'
*/
edit.head = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\CparController::edit
* @see app/Http/Controllers/CparController.php:147
* @route '/cpar/{cpar}/edit'
*/
const editForm = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CparController::edit
* @see app/Http/Controllers/CparController.php:147
* @route '/cpar/{cpar}/edit'
*/
editForm.get = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CparController::edit
* @see app/Http/Controllers/CparController.php:147
* @route '/cpar/{cpar}/edit'
*/
editForm.head = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

edit.form = editForm

/**
* @see \App\Http\Controllers\CparController::update
* @see app/Http/Controllers/CparController.php:166
* @route '/cpar/{cpar}'
*/
export const update = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put","patch"],
    url: '/cpar/{cpar}',
} satisfies RouteDefinition<["put","patch"]>

/**
* @see \App\Http\Controllers\CparController::update
* @see app/Http/Controllers/CparController.php:166
* @route '/cpar/{cpar}'
*/
update.url = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { cpar: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { cpar: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            cpar: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        cpar: typeof args.cpar === 'object'
        ? args.cpar.id
        : args.cpar,
    }

    return update.definition.url
            .replace('{cpar}', parsedArgs.cpar.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\CparController::update
* @see app/Http/Controllers/CparController.php:166
* @route '/cpar/{cpar}'
*/
update.put = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \App\Http\Controllers\CparController::update
* @see app/Http/Controllers/CparController.php:166
* @route '/cpar/{cpar}'
*/
update.patch = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

/**
* @see \App\Http\Controllers\CparController::update
* @see app/Http/Controllers/CparController.php:166
* @route '/cpar/{cpar}'
*/
const updateForm = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CparController::update
* @see app/Http/Controllers/CparController.php:166
* @route '/cpar/{cpar}'
*/
updateForm.put = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CparController::update
* @see app/Http/Controllers/CparController.php:166
* @route '/cpar/{cpar}'
*/
updateForm.patch = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

/**
* @see \App\Http\Controllers\CparController::destroy
* @see app/Http/Controllers/CparController.php:237
* @route '/cpar/{cpar}'
*/
export const destroy = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/cpar/{cpar}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\CparController::destroy
* @see app/Http/Controllers/CparController.php:237
* @route '/cpar/{cpar}'
*/
destroy.url = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { cpar: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { cpar: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            cpar: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        cpar: typeof args.cpar === 'object'
        ? args.cpar.id
        : args.cpar,
    }

    return destroy.definition.url
            .replace('{cpar}', parsedArgs.cpar.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\CparController::destroy
* @see app/Http/Controllers/CparController.php:237
* @route '/cpar/{cpar}'
*/
destroy.delete = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\CparController::destroy
* @see app/Http/Controllers/CparController.php:237
* @route '/cpar/{cpar}'
*/
const destroyForm = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CparController::destroy
* @see app/Http/Controllers/CparController.php:237
* @route '/cpar/{cpar}'
*/
destroyForm.delete = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroy.form = destroyForm

/**
* @see \App\Http\Controllers\CparController::updateProgress
* @see app/Http/Controllers/CparController.php:196
* @route '/cpar/{cpar}/progress'
*/
export const updateProgress = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateProgress.url(args, options),
    method: 'post',
})

updateProgress.definition = {
    methods: ["post"],
    url: '/cpar/{cpar}/progress',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\CparController::updateProgress
* @see app/Http/Controllers/CparController.php:196
* @route '/cpar/{cpar}/progress'
*/
updateProgress.url = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { cpar: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { cpar: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            cpar: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        cpar: typeof args.cpar === 'object'
        ? args.cpar.id
        : args.cpar,
    }

    return updateProgress.definition.url
            .replace('{cpar}', parsedArgs.cpar.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\CparController::updateProgress
* @see app/Http/Controllers/CparController.php:196
* @route '/cpar/{cpar}/progress'
*/
updateProgress.post = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateProgress.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CparController::updateProgress
* @see app/Http/Controllers/CparController.php:196
* @route '/cpar/{cpar}/progress'
*/
const updateProgressForm = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateProgress.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CparController::updateProgress
* @see app/Http/Controllers/CparController.php:196
* @route '/cpar/{cpar}/progress'
*/
updateProgressForm.post = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateProgress.url(args, options),
    method: 'post',
})

updateProgress.form = updateProgressForm

const CparController = { index, create, store, show, edit, update, destroy, updateProgress }

export default CparController