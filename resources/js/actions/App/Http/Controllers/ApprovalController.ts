import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\ApprovalController::approve
* @see app/Http/Controllers/ApprovalController.php:23
* @route '/cpar/{cpar}/approve'
*/
export const approve = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
})

approve.definition = {
    methods: ["post"],
    url: '/cpar/{cpar}/approve',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ApprovalController::approve
* @see app/Http/Controllers/ApprovalController.php:23
* @route '/cpar/{cpar}/approve'
*/
approve.url = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return approve.definition.url
            .replace('{cpar}', parsedArgs.cpar.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ApprovalController::approve
* @see app/Http/Controllers/ApprovalController.php:23
* @route '/cpar/{cpar}/approve'
*/
approve.post = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\ApprovalController::approve
* @see app/Http/Controllers/ApprovalController.php:23
* @route '/cpar/{cpar}/approve'
*/
const approveForm = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: approve.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\ApprovalController::approve
* @see app/Http/Controllers/ApprovalController.php:23
* @route '/cpar/{cpar}/approve'
*/
approveForm.post = (args: { cpar: number | { id: number } } | [cpar: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: approve.url(args, options),
    method: 'post',
})

approve.form = approveForm

const ApprovalController = { approve }

export default ApprovalController