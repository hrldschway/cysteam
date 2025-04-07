import React from 'react';

const Message = ({ text, timestamp, isMe }) => {
  // Simple time formatter without date-fns
  const getTimeAgo = (timestamp) => {
    try {
      const date = new Date(timestamp);
      const now = new Date();
      const seconds = Math.floor((now - date) / 1000);
      
      // Handle invalid dates
      if (isNaN(seconds)) {
        return 'just now';
      }
      
      let interval = Math.floor(seconds / 31536000); // years
      if (interval >= 1) {
        return interval === 1 ? '1 year ago' : `${interval} years ago`;
      }
      
      interval = Math.floor(seconds / 2592000); // months
      if (interval >= 1) {
        return interval === 1 ? '1 month ago' : `${interval} months ago`;
      }
      
      interval = Math.floor(seconds / 86400); // days
      if (interval >= 1) {
        return interval === 1 ? '1 day ago' : `${interval} days ago`;
      }
      
      interval = Math.floor(seconds / 3600); // hours
      if (interval >= 1) {
        return interval === 1 ? '1 hour ago' : `${interval} hours ago`;
      }
      
      interval = Math.floor(seconds / 60); // minutes
      if (interval >= 1) {
        return interval === 1 ? '1 minute ago' : `${interval} minutes ago`;
      }
      
      return seconds < 10 ? 'just now' : `${seconds} seconds ago`;
    } catch (e) {
      console.error('Error formatting date:', e);
      return 'unknown time';
    }
  };
  
  const formattedTime = getTimeAgo(timestamp);
  
  return (
    <div className={`message-container d-flex mb-2 ${isMe ? 'justify-content-end' : 'justify-content-start'}`}>
      <div 
        className={`message p-2 rounded ${isMe ? 'bg-primary text-white' : 'bg-light'}`}
        style={{ 
          maxWidth: '75%',
          position: 'relative'
        }}
      >
        <div className="message-text">
          {text}
        </div>
        <div 
          className={`message-time small ${isMe ? 'text-white-50' : 'text-muted'}`}
          style={{ fontSize: '0.7rem' }}
        >
          {formattedTime}
        </div>
      </div>
    </div>
  );
};

export default Message;