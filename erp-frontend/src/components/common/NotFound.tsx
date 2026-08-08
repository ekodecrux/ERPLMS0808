import React from 'react';
import { Link } from 'react-router-dom';

const NotFound: React.FC<{ message?: string }> = ({ message = 'Page Not Found' }) => {
  return (
    <div className="min-h-screen flex items-center justify-center bg-gray-50">
      <div className="text-center">
        <h1 className="text-9xl font-bold text-gray-200">404</h1>
        <h2 className="text-2xl font-semibold text-gray-700 mt-4">{message}</h2>
        <p className="text-gray-500 mt-2">The page you are looking for does not exist.</p>
        <Link to="/" className="btn-primary mt-6 inline-block">Go Home</Link>
      </div>
    </div>
  );
};

export default NotFound;
