// resources/js/components/Chat/ChatWidget.jsx
import React from 'react';
import { useChat } from '../../context/ChatContext';
import ChatButton from './ChatButton';
import ChatPanel from './ChatPanel';
// Import custom notification component
import NotificationContainer from './Notification';

const ChatWidget = () => {
    const { isOpen } = useChat();

    return (
        <div className="chat-widget">
            <NotificationContainer />
            <ChatButton />
            {isOpen && <ChatPanel />}
        </div>
    );
};

export default ChatWidget;