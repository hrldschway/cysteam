// resources/js/components/Chat/Message.jsx
import React from 'react';

const Message = ({ text, timestamp, isMe }) => {
    const date = new Date(timestamp);
    const timeString = date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    
    return (
        <div className={`d-flex mb-3 ${isMe ? 'justify-content-end' : 'justify-content-start'}`}>
            <div 
                className={`rounded p-2 ${isMe ? 'bg-primary text-white' : 'bg-white'}`}
                style={{ maxWidth: '75%', boxShadow: '0 1px 2px rgba(0,0,0,0.1)' }}
            >
                <div>{text}</div>
                <div className={`text-end ${isMe ? 'text-white-50' : 'text-muted'}`} style={{ fontSize: '0.7rem' }}>
                    {timeString}
                </div>
            </div>
        </div>
    );
};

export default Message;