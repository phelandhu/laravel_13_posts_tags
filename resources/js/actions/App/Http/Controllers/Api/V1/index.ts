import PostController from './PostController'
import TagController from './TagController'

const V1 = {
    PostController: Object.assign(PostController, PostController),
    TagController: Object.assign(TagController, TagController),
}

export default V1