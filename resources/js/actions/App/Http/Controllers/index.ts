import CparController from './CparController'
import ApprovalController from './ApprovalController'
import Admin from './Admin'
import Settings from './Settings'

const Controllers = {
    CparController: Object.assign(CparController, CparController),
    ApprovalController: Object.assign(ApprovalController, ApprovalController),
    Admin: Object.assign(Admin, Admin),
    Settings: Object.assign(Settings, Settings),
}

export default Controllers