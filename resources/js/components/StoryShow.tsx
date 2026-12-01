import story_list from '../../data/story_list.json';
import { useRef, useState, useEffect } from 'react';
import { useParams } from 'react-router-dom';
import { config } from "@/config";

function StoryShow() {
    const initialized = useRef(false);
    const [stories, setStories] = useState([]);
    const [loading, setLoading] = useState(false);
    const { id } = useParams();
    useEffect(() => {
        const loadStories = async () => {
            setLoading(true);
            const res = await axios.get(`${config.apiBaseUrl}/api/v1/stories`);
            setStories(res.data);
            setLoading(false);
        };
        loadStories();
    }, []);

    if (!initialized.current) {
        initialized.current = true
        console.log("id", id);
        let storyID = Number(id);
        const targetStory: Story | undefined = story_list.data.find(obj => obj.id === storyID);
        console.log("targetStory", targetStory?.content);

        return (
            <div>{targetStory?.content}</div>
        );
    } else {
        return (
            <div>File not found</div>
        );
    }
}

export default StoryShow