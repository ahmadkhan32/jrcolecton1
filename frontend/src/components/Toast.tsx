import React from 'react';
import { useStore } from '../context/StoreContext';

export const Toast: React.FC = () => {
  const { toastMessage } = useStore();
  if (!toastMessage) return null;

  return (
    <div
      role="status"
      aria-live="polite"
      className="fixed bottom-6 right-6 z-50 bg-plum-950 text-white px-5 py-3 rounded-xl shadow-2xl border border-gold-500/40 text-sm font-semibold"
    >
      {toastMessage}
    </div>
  );
};
