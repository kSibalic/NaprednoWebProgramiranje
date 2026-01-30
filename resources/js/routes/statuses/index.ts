import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\TaskStatusController::destroy
* @see app/Http/Controllers/TaskStatusController.php:28
* @route '/statuses/{status}'
*/
export const destroy = (args: { status: number | { id: number } } | [status: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/statuses/{status}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\TaskStatusController::destroy
* @see app/Http/Controllers/TaskStatusController.php:28
* @route '/statuses/{status}'
*/
destroy.url = (args: { status: number | { id: number } } | [status: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { status: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { status: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            status: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        status: typeof args.status === 'object'
        ? args.status.id
        : args.status,
    }

    return destroy.definition.url
            .replace('{status}', parsedArgs.status.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\TaskStatusController::destroy
* @see app/Http/Controllers/TaskStatusController.php:28
* @route '/statuses/{status}'
*/
destroy.delete = (args: { status: number | { id: number } } | [status: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\TaskStatusController::destroy
* @see app/Http/Controllers/TaskStatusController.php:28
* @route '/statuses/{status}'
*/
const destroyForm = (args: { status: number | { id: number } } | [status: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\TaskStatusController::destroy
* @see app/Http/Controllers/TaskStatusController.php:28
* @route '/statuses/{status}'
*/
destroyForm.delete = (args: { status: number | { id: number } } | [status: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroy.form = destroyForm

const statuses = {
    destroy: Object.assign(destroy, destroy),
}

export default statuses