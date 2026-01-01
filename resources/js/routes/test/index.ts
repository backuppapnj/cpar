import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see routes/web.php:23
* @route '/test-styling'
*/
export const styling = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: styling.url(options),
    method: 'get',
})

styling.definition = {
    methods: ["get","head"],
    url: '/test-styling',
} satisfies RouteDefinition<["get","head"]>

/**
* @see routes/web.php:23
* @route '/test-styling'
*/
styling.url = (options?: RouteQueryOptions) => {
    return styling.definition.url + queryParams(options)
}

/**
* @see routes/web.php:23
* @route '/test-styling'
*/
styling.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: styling.url(options),
    method: 'get',
})

/**
* @see routes/web.php:23
* @route '/test-styling'
*/
styling.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: styling.url(options),
    method: 'head',
})

/**
* @see routes/web.php:23
* @route '/test-styling'
*/
const stylingForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: styling.url(options),
    method: 'get',
})

/**
* @see routes/web.php:23
* @route '/test-styling'
*/
stylingForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: styling.url(options),
    method: 'get',
})

/**
* @see routes/web.php:23
* @route '/test-styling'
*/
stylingForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: styling.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

styling.form = stylingForm

const test = {
    styling: Object.assign(styling, styling),
}

export default test