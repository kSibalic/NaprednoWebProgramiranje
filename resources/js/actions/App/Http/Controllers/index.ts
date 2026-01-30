import DashboardController from './DashboardController'
import WorkspaceController from './WorkspaceController'
import ProjectController from './ProjectController'
import TaskStatusController from './TaskStatusController'
import TaskController from './TaskController'
import TaskCommentController from './TaskCommentController'
import WorkspaceMemberController from './WorkspaceMemberController'
import EventController from './EventController'
import Settings from './Settings'

const Controllers = {
    DashboardController: Object.assign(DashboardController, DashboardController),
    WorkspaceController: Object.assign(WorkspaceController, WorkspaceController),
    ProjectController: Object.assign(ProjectController, ProjectController),
    TaskStatusController: Object.assign(TaskStatusController, TaskStatusController),
    TaskController: Object.assign(TaskController, TaskController),
    TaskCommentController: Object.assign(TaskCommentController, TaskCommentController),
    WorkspaceMemberController: Object.assign(WorkspaceMemberController, WorkspaceMemberController),
    EventController: Object.assign(EventController, EventController),
    Settings: Object.assign(Settings, Settings),
}

export default Controllers