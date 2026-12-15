import PostController from './PostController'
import StoryController from './StoryController'
import Settings from './Settings'
import Api from './Api'

const Controllers = {
    PostController: Object.assign(PostController, PostController),
    StoryController: Object.assign(StoryController, StoryController),
    Settings: Object.assign(Settings, Settings),
    Api: Object.assign(Api, Api),
}

export default Controllers