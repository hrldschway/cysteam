// resources/js/components/Chat/Notification.jsx
import React, { useState, useEffect } from 'react';

const Notification = ({ message, onClose, duration = 2000, type = 'info' }) => {
  const [isExiting, setIsExiting] = useState(false);
  
  useEffect(() => {
    const timer = setTimeout(() => {
      setIsExiting(true);
      setTimeout(onClose, 300); // Wait for exit animation
    }, duration);
    
    return () => clearTimeout(timer);
  }, [onClose, duration]);

  // Get icon based on notification type
  const getIcon = () => {
    switch(type) {
      case 'success': return <i className="bi bi-check-circle-fill me-2"></i>;
      case 'warning': return <i className="bi bi-exclamation-triangle-fill me-2"></i>;
      case 'error': return <i className="bi bi-x-circle-fill me-2"></i>;
      case 'info':
      default: return <i className="bi bi-chat-dots-fill me-2"></i>;
    }
  };

  return (
    <div 
      className={`notification-toast shadow-lg ${isExiting ? 'exiting' : ''}`}
      style={{
        position: 'fixed',
        top: '20px',
        right: '20px',
        zIndex: 1060,
        maxWidth: '350px',
        backgroundColor: '#fff',
        borderRadius: '8px',
        overflow: 'hidden',
        border: 'none',
        boxShadow: '0 4px 12px rgba(0,0,0,0.15)',
        marginBottom: '10px'
      }}
    >
      <div className="notification-border" style={{ 
        height: '4px', 
        background: 'linear-gradient(to right, #4e73df, #36b9cc)', 
        width: '100%' 
      }}></div>
      
      <div className="p-3">
        <div className="d-flex align-items-start">
          <div className="text-primary">
            {getIcon()}
          </div>
          <div className="ms-2 me-4" style={{ lineHeight: '1.4' }}>
            {message}
          </div>
          <button 
            className="btn-close ms-auto align-self-start" 
            onClick={() => {
              setIsExiting(true);
              setTimeout(onClose, 300);
            }}
            aria-label="Close"
            style={{ marginTop: '-5px', marginRight: '-5px' }}
          ></button>
        </div>
      </div>
    </div>
  );
};

// Notification container
const NotificationContainer = () => {
  const [notifications, setNotifications] = useState([]);
  
  // Attach to window for global access
  React.useEffect(() => {
    window.showNotification = (message, type = 'info') => {
      const id = Date.now();
      setNotifications(prev => [...prev, { id, message, type }]);
      return id;
    };
    
    window.closeNotification = (id) => {
      setNotifications(prev => prev.filter(n => n.id !== id));
    };
    
    return () => {
      delete window.showNotification;
      delete window.closeNotification;
    };
  }, []);
  
  const handleClose = (id) => {
    setNotifications(prev => prev.filter(n => n.id !== id));
  };
  
  return (
    <div className="notifications-container" style={{ position: 'fixed', top: '20px', right: '20px', zIndex: 1060 }}>
      <style>{`
        @keyframes slideIn {
          from { transform: translateX(100%); opacity: 0; }
          to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes slideOut {
          from { transform: translateX(0); opacity: 1; }
          to { transform: translateX(100%); opacity: 0; }
        }
        
        .notification-toast {
          animation: slideIn 0.3s ease-out forwards;
          margin-bottom: 10px;
          transform-origin: top right;
        }
        
        .notification-toast.exiting {
          animation: slideOut 0.3s ease-in forwards;
        }
      `}</style>
      
      <div style={{ display: 'flex', flexDirection: 'column', alignItems: 'flex-end', gap: '10px' }}>
        {notifications.map(notification => (
          <Notification 
            key={notification.id}
            message={notification.message}
            type={notification.type}
            onClose={() => handleClose(notification.id)}
          />
        ))}
      </div>
    </div>
  );
};

export default NotificationContainer;