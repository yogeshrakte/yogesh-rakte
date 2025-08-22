import React from 'react';
import './KeyTakeaways.css';
import image from "./assets/images/takeaway.svg";

function KeyTakeaways() {
    return (
        <div className="key-takeaways">
            <div className="container-takeaway">
                <div className="right">
                    <img src={image} className='svg-image'/>
                </div>
                <div className="left">
                    
                    <ul>
                        <h2>Key Takeaways from this Program</h2>
                        <li><span>Video Lessons:</span> Science-backed emotional healing techniques.</li>
                        <li><span>Guided Audios:</span> Therapeutic exercises for nervous system regulation.</li>
                        <li><span>Reflective Journals:</span> Tools to uncover subconscious patterns.</li>
                        <li><span>Healing Community:</span> Access to a private support group.</li>
                        <li><span>Certificate:</span> Awarded upon successful completion of the program.</li>
                        <li><span>Monthly Meetups:</span> To stay in track of your proggress.</li>
                    </ul>
                </div>
            </div>
        </div>
    );
}

export default KeyTakeaways;