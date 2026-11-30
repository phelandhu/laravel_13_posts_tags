import posts from './posts'
import tags from './tags'

const api_v1 = {
    posts: Object.assign(posts, posts),
    tags: Object.assign(tags, tags),
}

export default api_v1