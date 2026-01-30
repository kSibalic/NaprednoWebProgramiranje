import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\TaskStatusController::store
* @see app/Http/Controllers/TaskStatusController.php:10
* @route '/projects/{project}/statuses'
*/
export const store = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/projects/{project}/statuses',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\TaskStatusController::store
* @see app/Http/Controllers/TaskStatusController.php:10
* @route '/projects/{project}/statuses'
*/
store.url = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { project: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { project: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            project: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        project: typeof args.project === 'object'
        ? args.project.id
        : args.project,
    }

    return store.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\TaskStatusController::store
* @see app/Http/Controllers/TaskStatusController.php:10
* @route '/projects/{project}/statuses'
*/
store.post = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\TaskStatusController::store
* @see app/Http/Controllers/TaskStatusController.php:10
* @route '/projects/{project}/statuses'
*/
const storeForm = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\TaskStatusController::store
* @see app/Http/Controllers/TaskStatusController.php:10
* @route '/projects/{project}/statuses'
*/
storeForm.post = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

store.form = storeForm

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

const TaskStatusController = { store, destroy }

export default TaskStatusController