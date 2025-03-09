import { createClient } from '@supabase/supabase-js';

let supabase = null;

export const initializeSupabase = (url, key, token) => {
  supabase = createClient(url, key, {
    global: {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    },
  });
  return supabase;
};

export const getSupabase = () => {
  if (!supabase) {
    throw new Error('Supabase client not initialized');
  }
  return supabase;
};