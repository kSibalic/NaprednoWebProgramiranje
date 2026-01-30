import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\WorkspaceMemberController::store
* @see app/Http/Controllers/WorkspaceMemberController.php:15
* @route '/workspace/{workspace}/members'
*/
export const store = (args: { workspace: number | { id: number } } | [workspace: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/workspace/{workspace}/members',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\WorkspaceMemberController::store
* @see app/Http/Controllers/WorkspaceMemberController.php:15
* @route '/workspace/{workspace}/members'
*/
store.url = (args: { workspace: number | { id: number } } | [workspace: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { workspace: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { workspace: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            workspace: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        workspace: typeof args.workspace === 'object'
        ? args.workspace.id
        : args.workspace,
    }

    return store.definition.url
            .replace('{workspace}', parsedArgs.workspace.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\WorkspaceMemberController::store
* @see app/Http/Controllers/WorkspaceMemberController.php:15
* @route '/workspace/{workspace}/members'
*/
store.post = (args: { workspace: number | { id: number } } | [workspace: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\WorkspaceMemberController::store
* @see app/Http/Controllers/WorkspaceMemberController.php:15
* @route '/workspace/{workspace}/members'
*/
const storeForm = (args: { workspace: number | { id: number } } | [workspace: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\WorkspaceMemberController::store
* @see app/Http/Controllers/WorkspaceMemberController.php:15
* @route '/workspace/{workspace}/members'
*/
storeForm.post = (args: { workspace: number | { id: number } } | [workspace: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Http\Controllers\WorkspaceMemberController::destroy
* @see app/Http/Controllers/WorkspaceMemberController.php:39
* @route '/workspace/{workspace}/members/{member}'
*/
export const destroy = (args: { workspace: number | { id: number }, member: number | { id: number } } | [workspace: number | { id: number }, member: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/workspace/{workspace}/members/{member}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\WorkspaceMemberController::destroy
* @see app/Http/Controllers/WorkspaceMemberController.php:39
* @route '/workspace/{workspace}/members/{member}'
*/
destroy.url = (args: { workspace: number | { id: number }, member: number | { id: number } } | [workspace: number | { id: number }, member: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
            workspace: args[0],
            member: args[1],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        workspace: typeof args.workspace === 'object'
        ? args.workspace.id
        : args.workspace,
        member: typeof args.member === 'object'
        ? args.member.id
        : args.member,
    }

    return destroy.definition.url
            .replace('{workspace}', parsedArgs.workspace.toString())
            .replace('{member}', parsedArgs.member.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\WorkspaceMemberController::destroy
* @see app/Http/Controllers/WorkspaceMemberController.php:39
* @route '/workspace/{workspace}/members/{member}'
*/
destroy.delete = (args: { workspace: number | { id: number }, member: number | { id: number } } | [workspace: number | { id: number }, member: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\WorkspaceMemberController::destroy
* @see app/Http/Controllers/WorkspaceMemberController.php:39
* @route '/workspace/{workspace}/members/{member}'
*/
const destroyForm = (args: { workspace: number | { id: number }, member: number | { id: number } } | [workspace: number | { id: number }, member: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\WorkspaceMemberController::destroy
* @see app/Http/Controllers/WorkspaceMemberController.php:39
* @route '/workspace/{workspace}/members/{member}'
*/
destroyForm.delete = (args: { workspace: number | { id: number }, member: number | { id: number } } | [workspace: number | { id: number }, member: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroy.form = destroyForm

const members = {
    store: Object.assign(store, store),
    destroy: Object.assign(destroy, destroy),
}

export default members