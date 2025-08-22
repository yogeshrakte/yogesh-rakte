import React from "react";
import "./CoachProfile.css";
import image from './assets/images/namrata.jpeg'

const CoachProfile = () => {
  return (
    <div className="coach-container">
      
      {/* Right - Text */}
      <div className="coach-text">
        <h2 className='about-coach'>About the Coach - Namrata Dhruve</h2>
        <p>Namrata is a Certified Emotional Healer and Parenting Coach with 14 years of experience as a Chartered Accountant. After overcoming her own struggles with self-doubt and generational trauma, she now empowers parents to break cycles and raise resilient adults that the nation needs.</p>
        <ul className="key-fure">
          <li>5+ years of coaching adults</li>
          <li>Creator of the "Trigger Release Framework"</li>
        </ul>
        <p><b>I believe everyone can heal their emotional wounds,just as I did by turning inward with courage and the right tools."</b></p>
        </div>

         {/* Left - Image */}
      <div className="coach-image">
        <img src={image} alt="Namrata Dhruve" className="unselectable"/>
      </div>
      
    </div>
  );
};  

export default CoachProfile;