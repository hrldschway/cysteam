import React, { createContext, useContext, useState, useEffect } from 'react';
import supabase, { setSupabaseAuthToken } from '../services/supabase';
import axios from 'axios';

const ChatContext = createContext();

export const useChat = () => useContext(ChatContext);

export const ChatProvider = ({ children }) => {
  const [chatOpen, setChatOpen] = useState(false);
  const [conversations, setConversations] = useState([]);
  const [activeConversation, setActiveConversation] = useState(null);
  const [messages, setMessages] = useState({});
  const [loading, setLoading] = useState(true);
  const [users, setUsers] = useState([]);
  const [unreadCount, setUnreadCount] = useState(0);
  const [currentUser, setCurrentUser] = useState(null);
  const [messageSubscriptions, setMessageSubscriptions] = useState({});
  const [processedMessageIds, setProcessedMessageIds] = useState(new Set());

  useEffect(() => {
    initializeChat();
    
    return () => {
      // Clean up subscriptions
    };
  }, []);

  const initializeChat = async () => {
    try {
      setLoading(true);
      
      // Get current authenticated user from Laravel
      const { data: userData } = await axios.get('/api/user');
      console.log('Current user:', userData);
      
      // Set current user first
      setCurrentUser(userData);
      
      // Sync current user to Supabase
      if (userData && userData.uuid) {
        await syncUserToSupabase(userData);
      }
      
      // Then fetch and sync other users
      await fetchUsers();
      
      // Fetch conversations from Supabase
      if (userData && userData.uuid) {
        await fetchConversations(userData.uuid);
        
        // Set up real-time subscriptions
        subscribeToConversations(userData.uuid);
      }
      
      setLoading(false);
    } catch (error) {
      console.error('Failed to initialize chat:', error);
      setLoading(false);
    }
  };

  // Fetch all users from Laravel (not Supabase)
  const fetchUsers = async () => {
	try {
	  console.log('Fetching users...');
	  const { data: usersData } = await axios.get('/api/chat/users');
	  console.log('Users fetched:', usersData);
	  
	  // Set users in state
	  setUsers(usersData || []);
	  
	  // Sync all users to Supabase in one batch
	  if (Array.isArray(usersData) && usersData.length > 0) {
		// Only add currentUser if it exists and has a uuid
		const usersToSync = [...usersData];
		if (currentUser && currentUser.uuid) {
		  usersToSync.push(currentUser);
		}
		await syncAllUsersToSupabase(usersToSync);
	  }
	} catch (error) {
	  console.error('Failed to fetch users:', error);
	}
  };

  // Subscribe to conversations using Supabase real-time
  const subscribeToConversations = async (userId) => {
	if (!userId) return;
  
	console.log('Setting up conversation subscriptions for user:', userId);
  
	// Subscribe to conversation changes
	const conversationSubscription = supabase
	  .channel('public:conversations')
	  .on('postgres_changes', { 
		event: '*',
		schema: 'public',
		table: 'conversations'
	  }, (payload) => {
		console.log('Conversation table changed:', payload);
		fetchConversations(userId);
	  })
	  .subscribe();
	  
	// Subscribe to conversation_participants changes (for read status)
	const participantsSubscription = supabase
	  .channel('public:conversation_participants')
	  .on('postgres_changes', { 
		event: 'UPDATE',
		schema: 'public',
		table: 'conversation_participants',
		filter: `user_id=eq.${userId}`
	  }, (payload) => {
		console.log('Participant read status changed:', payload);
		updateConversationReadStatus(payload.new.conversation_id, payload.new.last_read_at);
	  })
	  .subscribe();
	  
	// ONLY ONE subscription for messages - remove messageSubscription completely
	const allMessagesSubscription = supabase
	  .channel('all-messages')
	  .on('postgres_changes', { 
		event: 'INSERT',
		schema: 'public',
		table: 'messages'
	  }, async (payload) => {
		console.log('New message detected:', payload);
		const newMessage = payload.new;
		
		// Check if this message is for a conversation we're part of
		const isRelevant = await isUserPartOfConversation(userId, newMessage.conversation_id);
		if (isRelevant) {
		  console.log('Message is for one of our conversations');
		  
		  // Update the conversation with this new message
		  updateConversationWithMessage(newMessage);
		  
		  // Also update messages list if we're already tracking this conversation's messages
		  if (messages[newMessage.conversation_id]) {
			setMessages(prevMessages => {
			  const conversationMessages = [...(prevMessages[newMessage.conversation_id] || [])];
			  
			  // Check if message already exists to prevent duplicates
			  if (!conversationMessages.some(msg => msg.id === newMessage.id)) {
				conversationMessages.push(newMessage);
			  }
			  
			  return {
				...prevMessages,
				[newMessage.conversation_id]: conversationMessages
			  };
			});
		  }
		}
	  })
	  .subscribe();
		
	return () => {
	  conversationSubscription.unsubscribe();
	  participantsSubscription.unsubscribe();
	  allMessagesSubscription.unsubscribe();
	};
  };

  // Helper function to check if user is part of a conversation
  const isUserPartOfConversation = async (userId, conversationId) => {
    try {
      const { data, error } = await supabase
        .from('conversation_participants')
        .select('user_id')
        .eq('conversation_id', conversationId)
        .eq('user_id', userId)
        .single();
        
      return !!data;
    } catch (error) {
      console.error('Error checking if user is part of conversation:', error);
      return false;
    }
  };

  // Process conversations to get additional data
  const processConversations = async (conversationsData, userId) => {
    const conversationsWithDetails = await Promise.all(conversationsData.map(async (conv) => {
      // Get the last message for each conversation
      const { data: messagesData } = await supabase
        .from('messages')
        .select('id, content, user_id, created_at')
        .eq('conversation_id', conv.conversation_id)
        .order('created_at', { ascending: false })
        .limit(1);
        
      const lastMessage = messagesData && messagesData.length > 0 ? messagesData[0] : null;
      
      // Get all participants for the conversation
      const { data: participantsData } = await supabase
        .from('conversation_participants')
        .select(`
          user_id,
          user:chat_users (
            id,
            name,
            avatar_url
          )
        `)
        .eq('conversation_id', conv.conversation_id);
        
      const participants = participantsData?.map(p => p.user) || [];
      
      // Count unread messages
      const { count, error } = await supabase
        .from('messages')
        .select('id', { count: 'exact' })
        .eq('conversation_id', conv.conversation_id)
        .gt('created_at', conv.last_read_at || '1970-01-01')
        .neq('user_id', userId);
        
      const unreadCount = error ? 0 : (count || 0);
      
      return {
        id: conv.conversation_id,
        ...conv.conversation,
        last_message: lastMessage,
        participants,
        unread_count: unreadCount
      };
    }));
    
    setConversations(conversationsWithDetails);
    
    // Count total unread messages
    const totalUnread = conversationsWithDetails.reduce((total, conv) => {
      return total + (conv.unread_count || 0);
    }, 0);
    
    setUnreadCount(totalUnread);
  };

  // Fetch conversations using Supabase
  const fetchConversations = async (userId) => {
    if (!userId) return;
  
    try {
      console.log('Fetching conversations for user:', userId);
      
      // Get all conversations this user is part of
      const { data: participantData, error: partError } = await supabase
        .from('conversation_participants')
        .select('conversation_id, last_read_at')
        .eq('user_id', userId);
        
      if (partError) {
        console.error('Error fetching user conversations:', partError);
        return;
      }
      
      if (!participantData || participantData.length === 0) {
        console.log('User has no conversations');
        setConversations([]);
        return;
      }
      
      const conversationIds = participantData.map(p => p.conversation_id);
      
      // Fetch conversation details
      const { data: conversationsData, error: convError } = await supabase
        .from('conversations')
        .select(`
          *,
          participants:conversation_participants(
            user_id,
            last_read_at,
            user:chat_users(id, name, email, avatar_url)
          )
        `)
        .in('id', conversationIds);
        
      if (convError) {
        console.error('Error fetching conversations:', convError);
        return;
      }
      
      // Get last message for each conversation
      const convsWithLastMessage = await Promise.all(conversationsData.map(async (conv) => {
        const { data: lastMessage, error: msgError } = await supabase
          .from('messages')
          .select('*')
          .eq('conversation_id', conv.id)
          .order('created_at', { ascending: false })
          .limit(1)
          .single();
          
        if (msgError && msgError.code !== 'PGRST116') { // Not found error
          console.error(`Error getting last message for conversation ${conv.id}:`, msgError);
        }
        
        // Calculate unread count
        let unreadCount = 0;
        if (lastMessage) {
          const userParticipant = participantData.find(p => p.conversation_id === conv.id);
          const lastReadAt = userParticipant?.last_read_at;
          
          if (lastReadAt && new Date(lastMessage.created_at) > new Date(lastReadAt) && 
              lastMessage.user_id !== userId) {
            // Get count of all messages after last_read_at
            const { count, error: countError } = await supabase
              .from('messages')
              .select('id', { count: 'exact', head: true })
              .eq('conversation_id', conv.id)
              .gt('created_at', lastReadAt)
              .neq('user_id', userId);
              
            if (countError) {
              console.error('Error counting unread messages:', countError);
            } else {
              unreadCount = count;
            }
          }
        }
        
        // Process participants
        const processedParticipants = conv.participants.map(p => ({
          id: p.user_id,
          name: p.user?.name,
          email: p.user?.email,
          avatar_url: p.user?.avatar_url,
          last_read_at: p.last_read_at
        }));
        
        return {
          ...conv,
          participants: processedParticipants,
          last_message: lastMessage || null,
          unread_count: unreadCount
        };
      }));
      
      // Sort by last message, newest first
      const sortedConversations = convsWithLastMessage.sort((a, b) => {
        const timeA = a.last_message?.created_at || a.created_at || '0';
        const timeB = b.last_message?.created_at || b.created_at || '0';
        return new Date(timeB) - new Date(timeA);
      });
      
      console.log('Fetched and sorted conversations:', sortedConversations);
      setConversations(sortedConversations);
      
      // Calculate total unread count
      const totalUnread = sortedConversations.reduce((sum, conv) => sum + (conv.unread_count || 0), 0);
      setUnreadCount(totalUnread);
      
    } catch (error) {
      console.error('Failed to fetch conversations:', error);
    }
  };

  // Fetch messages for a conversation using Supabase
  const fetchMessages = async (conversationId) => {
    if (!conversationId) return;
  
    setLoading(true);
  
    try {
      // Get existing messages
      const { data, error } = await supabase
        .from('messages')
        .select('*')
        .eq('conversation_id', conversationId)
        .order('created_at', { ascending: true });
    
      if (error) {
        console.error('Error fetching messages:', error);
        return;
      }
    
      // Update messages state with fetched messages
      setMessages(prevMessages => ({
        ...prevMessages,
        [conversationId]: data
      }));
    
      // Also subscribe to new messages
      subscribeToMessages(conversationId);
    
    } catch (error) {
      console.error('Failed to fetch messages:', error);
    } finally {
      setLoading(false);
    }
  };

  // Update the subscribeToMessages function

const subscribeToMessages = (conversationId) => {
  if (!conversationId) return;
  
  // Don't create duplicate subscriptions
  if (messageSubscriptions[conversationId]) return;
  
  console.log(`Subscribing to messages for conversation: ${conversationId}`);
  
  const subscription = supabase
    .channel(`messages:${conversationId}`)
    .on('postgres_changes', {
      event: 'INSERT',
      schema: 'public',
      table: 'messages',
      filter: `conversation_id=eq.${conversationId}`
    }, (payload) => {
      console.log('New message received:', payload);
      
      const newMessage = payload.new;
      
      // Update messages state
      setMessages(prevMessages => {
        const conversationMessages = [...(prevMessages[conversationId] || [])];
        
        // Check if message already exists to prevent duplicates
        if (!conversationMessages.some(msg => msg.id === newMessage.id)) {
          conversationMessages.push(newMessage);
        }
        
        return {
          ...prevMessages,
          [conversationId]: conversationMessages
        };
      });
      
      // Also update conversation's last message and unread count
      updateConversationWithMessage(newMessage);
      
      // Only mark as read if it's from current user or manually opened by user
      // Do NOT automatically mark as read just because subscription fired
      if (newMessage.user_id === currentUser?.uuid) {
        console.log('Message is from current user, no need to mark as read');
      }
    })
    .subscribe();
  
  // Store the subscription
  setMessageSubscriptions(prev => ({
    ...prev,
    [conversationId]: subscription
  }));
  
  return () => {
    console.log(`Unsubscribing from messages for conversation: ${conversationId}`);
    subscription.unsubscribe();
    setMessageSubscriptions(prev => {
      const newSubscriptions = { ...prev };
      delete newSubscriptions[conversationId];
      return newSubscriptions;
    });
  };
};

  // Update a conversation's last message
  const updateConversationLastMessage = (conversationId, message) => {
    setConversations(prevConversations => {
      return prevConversations.map(conv => {
        if (conv.id === conversationId) {
          return {
            ...conv,
            last_message: message
          };
        }
        return conv;
      });
    });
  };

  // Modify updateConversationWithMessage to check active conversation dynamically

const updateConversationWithMessage = (message) => {
  if (!message || !message.conversation_id) return;
  
  // Check if we've already processed this message
  if (processedMessageIds.has(message.id)) {
    console.log('Message already processed, skipping:', message.id);
    return;
  }
  
  // Create a local copy of the processed IDs set to prevent race conditions
  const currentProcessedIds = new Set(processedMessageIds);
  currentProcessedIds.add(message.id);
  
  // Update the state
  setProcessedMessageIds(currentProcessedIds);
  
  console.log('Updating conversation with new message:', message);
  
  // Get current active conversation ID
  const currentActiveConversationId = activeConversation?.id;
  
  setConversations(prevConversations => {
    // Find the conversation this message belongs to
    const updatedConversations = prevConversations.map(conv => {
      if (conv.id === message.conversation_id) {
        // Check if this message should be marked as unread
        const isFromOthers = message.user_id !== currentUser?.uuid;
        const isConversationActive = conv.id === currentActiveConversationId;
        
        // Add checks for chat open status
        const isChatOpen = chatOpen;
        const shouldIncrementUnread = isFromOthers && (!isConversationActive || !isChatOpen);
        
        console.log(`Message for conversation ${conv.id}:`, {
          isFromOthers,
          isConversationActive,
          isChatOpen,
          shouldIncrementUnread,
          currentActiveConversationId
        });
        
        // Update the conversation with new message and unread count
        return {
          ...conv,
          last_message: message,
          unread_count: shouldIncrementUnread ? (conv.unread_count || 0) + 1 : conv.unread_count
        };
      }
      return conv;
    });
    
    // Calculate new total unread count
    const newTotalUnread = updatedConversations.reduce(
      (sum, conv) => sum + (conv.unread_count || 0), 
      0
    );
    
    // Update the unread count immediately
    setUnreadCount(newTotalUnread);
    console.log('New total unread count:', newTotalUnread);
    
    // Sort conversations by last message timestamp, newest first
    return updatedConversations.sort((a, b) => {
      const timeA = a.last_message?.created_at || a.created_at || '0';
      const timeB = b.last_message?.created_at || b.created_at || '0';
      return new Date(timeB) - new Date(timeA);
    });
  });
};

  // Send a message using Supabase
const sendMessage = async (conversationId, content) => {
  if (!conversationId || !content.trim() || !currentUser?.uuid) return null;
  
  try {
    const newMessage = {
      conversation_id: conversationId,
      user_id: currentUser.uuid,
      content: content.trim(),
      created_at: new Date().toISOString()
    };
    
    const { data, error } = await supabase
      .from('messages')
      .insert([newMessage])
      .select();
      
    if (error) {
      console.error('Error sending message:', error);
      return null;
    }
    
    // Update message list for this conversation
    setMessages(prevMessages => {
      const conversationMessages = [...(prevMessages[conversationId] || [])];
      conversationMessages.push(data[0]);
      
      return {
        ...prevMessages,
        [conversationId]: conversationMessages
      };
    });
    
    // Update conversation with this new message
    updateConversationWithMessage(data[0]);
    
    return data[0];
  } catch (error) {
    console.error('Failed to send message:', error);
    return null;
  }
};
  
  // Start a new conversation with selected users
const createConversation = async (participantIds, name = null, isGroup = false) => {
	if (!currentUser?.uuid) return null;
	
	try {
	  console.log('Creating conversation with participants:', participantIds);
	  console.log('Current user UUID:', currentUser.uuid);
	  
	  // First create the conversation
	  const { data: conversation, error: convError } = await supabase
		.from('conversations')
		.insert([{
		  name: name,
		  is_group: isGroup,
		  created_by: currentUser.uuid,
		  created_at: new Date().toISOString()
		}])
		.select();
		
	  if (convError) {
		console.error('Error creating conversation:', convError);
		return null;
	  }
	  
	  console.log('Conversation created:', conversation);
	  
	  if (!conversation || conversation.length === 0) {
		console.error('No conversation returned after insert');
		return null;
	  }
	  
	  const conversationId = conversation[0].id;
	  
	  // Add participants one by one to avoid batch issues
	  const allParticipants = [...new Set([currentUser.uuid, ...participantIds])];
	  
	  for (const userId of allParticipants) {
		console.log('Adding participant:', userId, 'to conversation:', conversationId);
		
		const { error: partError } = await supabase
		  .from('conversation_participants')
		  .insert([{
			conversation_id: conversationId,
			user_id: userId,
			last_read_at: new Date().toISOString()
		  }]);
		  
		if (partError) {
		  console.error(`Error adding participant ${userId}:`, partError);
		  // Continue with other participants even if one fails
		}
	  }
	  
	  console.log('Participants added successfully');
	  
	  // Fetch the complete conversation
	  await fetchConversations(currentUser.uuid);
	  
	  return conversation[0];
	} catch (error) {
	  console.error('Failed to create conversation:', error);
	  return null;
	}
  };

  const toggleChat = () => {
    setChatOpen(prev => !prev);
  };

  const selectConversation = (conversation) => {
    setActiveConversation(conversation);
  };

  const closeConversation = () => {
    setActiveConversation(null);
  };

  const syncUserToSupabase = async (user) => {
	if (!user || !user.uuid) return;
	
	try {
	  console.log('Syncing user to Supabase:', user);
	  
	  // Check if user already exists in Supabase
	  const { data: existingUser } = await supabase
		.from('chat_users')
		.select('id')
		.eq('id', user.uuid)
		.single();
		
	  if (existingUser) {
		console.log('User already exists in Supabase');
		return;
	  }
	  
	  // Insert user into chat_users table
	  const { error } = await supabase
		.from('chat_users')
		.insert([{
		  id: user.uuid,
		  name: user.name,
		  email: user.email,
		  avatar_url: user.avatar_url || null
		}]);
		
	  if (error) {
		console.error('Error syncing user to Supabase:', error);
	  } else {
		console.log('User synced to Supabase successfully');
	  }
	} catch (error) {
	  console.error('Failed to sync user to Supabase:', error);
	}
  };

  const syncAllUsersToSupabase = async (users) => {
	if (!Array.isArray(users) || users.length === 0) return;
	
	try {
	  console.log('Batch syncing users to Supabase');
	  
	  // Filter out any null/undefined users and map to the format needed for Supabase
	  const userData = users
		.filter(user => user && (user.uuid || user.id))
		.map(user => ({
		  id: user.uuid || user.id,
		  name: user.name || 'Unknown',
		  email: user.email || '',
		  avatar_url: user.avatar_url || null
		}));
	  
	  if (userData.length === 0) {
		console.log('No valid users to sync');
		return;
	  }
	  
	  console.log('Syncing users:', userData);
	  
	  // Use upsert to insert or update users
	  const { error } = await supabase
		.from('chat_users')
		.upsert(userData, { 
		  onConflict: 'id',
		  ignoreDuplicates: false
		});
		
	  if (error) {
		console.error('Error batch syncing users:', error);
	  } else {
		console.log('Users synced successfully');
	  }
	} catch (error) {
	  console.error('Failed to batch sync users:', error);
	}
  };

  // Improve the markConversationAsRead function

const markConversationAsRead = async (conversationId) => {
  if (!conversationId || !currentUser?.uuid) return;
  
  try {
    console.log('Marking conversation as read:', conversationId);
    
    // Update the last_read_at timestamp for the current user
    const now = new Date().toISOString();
    const { error } = await supabase
      .from('conversation_participants')
      .update({ last_read_at: now })
      .eq('conversation_id', conversationId)
      .eq('user_id', currentUser.uuid);
    
    if (error) {
      console.error('Error marking conversation as read:', error);
      return;
    }
    
    // Immediately update the conversations state to show 0 unread
    setConversations(prev => {
      const updated = prev.map(conv => {
        if (conv.id === conversationId) {
          const updatedParticipants = conv.participants?.map(p => {
            if (p.id === currentUser.uuid) {
              return { ...p, last_read_at: now };
            }
            return p;
          });
          
          return {
            ...conv,
            participants: updatedParticipants,
            unread_count: 0
          };
        }
        return conv;
      });
      
      // Recalculate total unread count
      const totalUnread = updated.reduce((sum, conv) => sum + (conv.unread_count || 0), 0);
      setUnreadCount(totalUnread);
      
      return updated;
    });
    
    console.log('Conversation marked as read successfully');
    
  } catch (error) {
    console.error('Failed to mark conversation as read:', error);
  }
};

  // Add this helper function to update conversation read status
  const updateConversationReadStatus = (conversationId, lastReadAt) => {
    if (!conversationId || !lastReadAt) return;
    
    setConversations(prevConversations => {
      return prevConversations.map(conv => {
        if (conv.id === conversationId) {
          // Update this conversation's unread count
          return {
            ...conv,
            unread_count: 0 // Reset to 0 since the user has read all messages
          };
        }
        return conv;
      });
    });
    
    // Also update the total unread count
    recalculateUnreadCount();
  };

  // Add a function to recalculate the total unread count
  const recalculateUnreadCount = () => {
    setUnreadCount(prev => {
      const newCount = conversations.reduce((sum, conv) => sum + (conv.unread_count || 0), 0);
      console.log('Recalculated unread count:', newCount);
      return newCount;
    });
  };

  const value = {
    chatOpen,
    toggleChat,
    conversations,
    activeConversation,
    selectConversation,
    closeConversation,
    messages,
    fetchMessages,
    sendMessage,
    createConversation,
    loading,
    unreadCount,
    currentUser,
    users,
    fetchUsers,
    subscribeToMessages,
    markConversationAsRead  // Add this line
  };

  return (
    <ChatContext.Provider value={value}>
      {children}
    </ChatContext.Provider>
  );
};