import users from './users'
import departments from './departments'
import categories from './categories'

const admin = {
    users: Object.assign(users, users),
    departments: Object.assign(departments, departments),
    categories: Object.assign(categories, categories),
}

export default admin