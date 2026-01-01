import UserController from './UserController'
import DepartmentController from './DepartmentController'
import CategoryController from './CategoryController'

const Admin = {
    UserController: Object.assign(UserController, UserController),
    DepartmentController: Object.assign(DepartmentController, DepartmentController),
    CategoryController: Object.assign(CategoryController, CategoryController),
}

export default Admin