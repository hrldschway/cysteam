import React, { useState } from 'react';
import { useChat } from '../../context/ChatContext';

const ChatList = () => {
  const { 
    conversations, 
    users, 
    loading, 
    currentUser, 
    selectConversation,
    createConversation 
  } = useChat();
  
  const [activeTab, setActiveTab] = useState('conversations');
  const [searchTerm, setSearchTerm] = useState('');

  // Define this function at the top level of the component
  // so it's available for all uses inside the component
  const getConversationName = (conversation, currentUserId) => {
    if (conversation.name) return conversation.name;
    if (!conversation.is_group && conversation.participants) {
      const otherParticipant = conversation.participants.find(p => p.id !== currentUserId);
      return otherParticipant?.name || 'Unknown';
    }
    return 'Unnamed Conversation';
  };

  // Filter conversations/users based on search term
  const filteredConversations = conversations.filter(conv => {
    const name = conv.name || getConversationName(conv, currentUser?.uuid);
    return name.toLowerCase().includes(searchTerm.toLowerCase());
  });

  const filteredUsers = users.filter(user => {
    // Don't show current user in the list
    if (user.id === currentUser?.uuid) return false;
    
    return user.name.toLowerCase().includes(searchTerm.toLowerCase()) || 
           user.email.toLowerCase().includes(searchTerm.toLowerCase());
  });

  // Start a new conversation with a user
  const startConversation = async (user) => {
    try {
      console.log('Starting conversation with user:', user);
      
      // Check if conversation already exists
      const existingConversation = conversations.find(conv => {
        if (conv.is_group) return false;
        
        const participants = conv.participants || [];
        return participants.some(p => p.id === user.id) && participants.length === 2;
      });
      
      if (existingConversation) {
        console.log('Using existing conversation:', existingConversation);
        selectConversation(existingConversation);
        return;
      }
      
      // Create new conversation
      console.log('Creating new conversation with:', user.name);
      const newConv = await createConversation([user.id], null, false);
      
      if (newConv) {
        console.log('New conversation created:', newConv);
        selectConversation(newConv);
      } else {
        console.error('Failed to create conversation with:', user.name);
      }
    } catch (error) {
      console.error('Error in startConversation:', error);
    }
  };

  if (loading) {
    return (
      <div style={{ 
        display: 'flex', 
        flexDirection: 'column', 
        alignItems: 'center', 
        justifyContent: 'center',
        height: '100%',
        padding: '20px' 
      }}>
        <div style={{
          width: '30px',
          height: '30px',
          border: '3px solid #e6e6e6',
          borderTop: '3px solid #3699FF',
          borderRadius: '50%',
          animation: 'spin 1s linear infinite',
          marginBottom: '10px'
        }}></div>
        <style>{`
          @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
          }
        `}</style>
        <p style={{ color: '#7E8299', margin: '0' }}>Loading...</p>
      </div>
    );
  }

  return (
    <div style={{ display: 'flex', flexDirection: 'column', height: '100%' }}>
      <div style={{ display: 'flex', borderBottom: '1px solid #E4E6EF' }}>
        <button 
          onClick={() => setActiveTab('conversations')} 
          style={{
            flex: 1,
            padding: '10px',
            background: activeTab === 'conversations' ? '#F3F6F9' : 'transparent',
            border: 'none',
            borderBottom: activeTab === 'conversations' ? '2px solid #3699FF' : 'none',
            cursor: 'pointer'
          }}
        >
          Conversations
        </button>
        <button 
          onClick={() => setActiveTab('users')} 
          style={{
            flex: 1,
            padding: '10px',
            background: activeTab === 'users' ? '#F3F6F9' : 'transparent',
            border: 'none',
            borderBottom: activeTab === 'users' ? '2px solid #3699FF' : 'none',
            cursor: 'pointer'
          }}
        >
          Users
        </button>
      </div>
      
      <div style={{ padding: '10px' }}>
        <input
          type="text"
          placeholder={`Search ${activeTab}...`}
          value={searchTerm}
          onChange={(e) => setSearchTerm(e.target.value)}
          style={{
            width: '100%',
            padding: '8px 12px',
            borderRadius: '20px',
            border: '1px solid #E4E6EF',
            outline: 'none'
          }}
        />
      </div>
      
      <div style={{ flex: 1, overflow: 'auto', padding: '10px' }}>
        {activeTab === 'conversations' ? (
          filteredConversations.length > 0 ? (
            filteredConversations.map(conversation => (
              <ConversationItem
                key={conversation.id}
                conversation={conversation}
                currentUserId={currentUser?.uuid}
                onClick={() => selectConversation(conversation)}
                getConversationName={getConversationName}
              />
            ))
          ) : (
            <div style={{ textAlign: 'center', padding: '20px', color: '#7E8299' }}>
              No conversations yet
            </div>
          )
        ) : (
          filteredUsers.length > 0 ? (
            filteredUsers.map(user => (
              <UserItem
                key={user.id}
                user={user}
                onClick={() => startConversation(user)}
              />
            ))
          ) : (
            <div style={{ textAlign: 'center', padding: '20px', color: '#7E8299' }}>
              No users found
            </div>
          )
        )}
      </div>
    </div>
  );
};

const ConversationItem = ({ conversation, currentUserId, onClick, getConversationName }) => {
  // Get conversation name - for DMs use the other person's name
  const name = conversation.name || getConversationName(conversation, currentUserId);
  
  // Get last message preview
  const lastMessage = conversation.last_message?.content || 'No messages yet';
  
  // Format time
  const time = conversation.last_message?.created_at 
    ? new Date(conversation.last_message.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
    : '';

  return (
    <div 
      onClick={onClick}
      style={{
        display: 'flex',
        padding: '10px',
        borderRadius: '8px',
        marginBottom: '5px',
        cursor: 'pointer',
        backgroundColor: conversation.unread_count > 0 ? '#F8F9FA' : 'transparent'
      }}
      onMouseOver={(e) => e.currentTarget.style.backgroundColor = '#F3F6F9'}
      onMouseOut={(e) => e.currentTarget.style.backgroundColor = conversation.unread_count > 0 ? '#F8F9FA' : 'transparent'}
    >
      <div style={{
        width: '40px',
        height: '40px',
        borderRadius: '50%',
        backgroundColor: '#E1F0FF',
        color: '#3699FF',
        display: 'flex',
        alignItems: 'center',
        justifyContent: 'center',
        marginRight: '10px',
        fontWeight: '500'
      }}>
        {name.charAt(0).toUpperCase()}
      </div>
      
      <div style={{ flex: 1, minWidth: 0 }}>
        <div style={{ 
          fontWeight: conversation.unread_count > 0 ? '600' : '500',
          fontSize: '14px',
          marginBottom: '3px',
          whiteSpace: 'nowrap',
          overflow: 'hidden',
          textOverflow: 'ellipsis'
        }}>
          {name}
        </div>
        <div style={{ 
          fontSize: '12px',
          color: conversation.unread_count > 0 ? '#3F4254' : '#7E8299',
          whiteSpace: 'nowrap',
          overflow: 'hidden',
          textOverflow: 'ellipsis'
        }}>
          {lastMessage}
        </div>
      </div>
      
      <div style={{ display: 'flex', flexDirection: 'column', alignItems: 'flex-end', marginLeft: '5px' }}>
        {time && (
          <div style={{ fontSize: '11px', color: '#B5B5C3', marginBottom: '5px' }}>
            {time}
          </div>
        )}
        
        {conversation.unread_count > 0 && (
          <div style={{
            minWidth: '18px',
            height: '18px',
            borderRadius: '50%',
            backgroundColor: '#3699FF',
            color: 'white',
            fontSize: '11px',
            display: 'flex',
            alignItems: 'center',
            justifyContent: 'center',
            padding: '0 5px'
          }}>
            {conversation.unread_count > 99 ? '99+' : conversation.unread_count}
          </div>
        )}
      </div>
    </div>
  );
};

const UserItem = ({ user, onClick }) => {
  return (
    <div 
      onClick={onClick}
      style={{
        display: 'flex',
        padding: '10px',
        borderRadius: '8px',
        marginBottom: '5px',
        cursor: 'pointer'
      }}
      onMouseOver={(e) => e.currentTarget.style.backgroundColor = '#F3F6F9'}
      onMouseOut={(e) => e.currentTarget.style.backgroundColor = 'transparent'}
    >
      <div style={{
        width: '40px',
        height: '40px',
        borderRadius: '50%',
        backgroundColor: '#E1F0FF',
        color: '#3699FF',
        display: 'flex',
        alignItems: 'center',
        justifyContent: 'center',
        marginRight: '10px',
        fontWeight: '500'
      }}>
        {user.name.charAt(0).toUpperCase()}
      </div>
      
      <div style={{ flex: 1, minWidth: 0 }}>
        <div style={{ 
          fontWeight: '500',
          fontSize: '14px',
          marginBottom: '3px',
          whiteSpace: 'nowrap',
          overflow: 'hidden',
          textOverflow: 'ellipsis'
        }}>
          {user.name}
        </div>
        <div style={{ 
          fontSize: '12px',
          color: '#7E8299',
          whiteSpace: 'nowrap',
          overflow: 'hidden',
          textOverflow: 'ellipsis'
        }}>
          {user.email}
        </div>
      </div>
    </div>
  );
};

export default ChatList;