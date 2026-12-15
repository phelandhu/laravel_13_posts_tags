import { useState, useEffect } from "react";
import { Link } from '@inertiajs/react'
import axios from "axios";
import StoryTag from './Tag';
import { config } from "@/config";

interface Story {
    id: number; // Unique identifier
    title: string; // Display text
    tags: { 
        id: number; 
        name: string; 
        description: string 
    }[]; // Tags for the story
    description: string; // Story description
    content: string;  // Story
}

function StoryListByTag() {
    const [stories, setStories] = useState([]);
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        const loadStories = async () => {
            setLoading(true);
            const res = await axios.get(`${config.apiBaseUrl}/api/v1/stories`);
            setStories(res.data);
            setLoading(false);
        };
        loadStories();
    }, []);

    return (
        <>

            <div className="cards">
                {
                loading ? <p>Loading...</p> : Array.isArray(stories) && stories.map((story) => (
                <article className="card" key={story.id}>
                    <div>
                        <span><Link href={`/story/${story.id}`}>{story.title}</Link></span> - {story.description}
                    </div>
                    {Array.isArray(story.tags) && story.tags.map((tag) => (
                        <StoryTag key={tag.id} tag={tag} />
                    ))}
                </article>
                ))}
            </div>                
        </>
    )
}

export default StoryListByTag