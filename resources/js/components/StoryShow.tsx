import axios from "axios";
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
            console.log("ID Test: ", id);
            const resURL = `${config.apiBaseUrl}/api/v1/stories/${id}`;
            console.log(resURL);
            const res = await axios.get(`${config.apiBaseUrl}/api/v1/story/${id}`);
//            const res = await axios.get(resURL);
            console.log("Response: ", res.data)
            setStories(res);
            setLoading(false);
        };
        loadStories();
    }, []);

    if (!initialized.current) {
        initialized.current = true
        console.log("id", id);
        console.log("Story: ", stories)
//        let storyID = Number(id);
//        const targetStory: Story | undefined = story_list.data.find(obj => obj.id === storyID);
//        console.log("targetStory", targetStory?.content);

        return (

            <div>Test</div>
        );
    } else {
        return (
            <div>File not found</div>
        );
    }
}

export default StoryShow