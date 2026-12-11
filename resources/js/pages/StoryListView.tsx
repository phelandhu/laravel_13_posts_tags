import React from "react";
import ErrorBoundary from '../components/errorBoundary';
import { config } from '@/config';
import '../../css/app.css'
import "../../css/StoryIndex.css";
import StoryListByTag from "../components/StoryListByTag";
import TagList from '../components/TagList';

function StoryListView() {

    return (
        <>
            <div className="app__body">
                <TagList />

                <section className="panel panel--right">
                    <h2>Stories tagged Action{}</h2>
                    <StoryListByTag />
                </section>
            </div>
        <script src="js/hello.js"></script>
        </>
    )
}

export default StoryListView
