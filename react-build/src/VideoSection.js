import React from "react";
import "./VideoSection.css";

const VideoSection = () => {
  return (
    <div className="video-container">
      <h2 className="testimonial">Get to know more about Course</h2>
      <div className="video-wrapper">
      <iframe
          className="video"
          src="https://www.youtube.com/embed/RNJrPZhISb4"
          title="YouTube video player"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
          allowFullScreen
        ></iframe>
      </div>
    </div>
  );
};

export default VideoSection;
