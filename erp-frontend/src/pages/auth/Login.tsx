import React, { useState } from 'react';
import { useNavigate, Link } from 'react-router-dom';
import { useDispatch } from 'react-redux';
import { toast } from 'react-toastify';
import { mockAuthService } from '../../services/mockAuth';
import { setCredentials, setLoading } from '../../store/slices/authSlice';

const Login: React.FC = () => {
  const navigate = useNavigate();
  const dispatch = useDispatch();
  const [formData, setFormData] = useState({ username: '', password: '' });
  const [showDemo, setShowDemo] = useState(false);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    dispatch(setLoading(true));
    try {
      const res = await mockAuthService.login(formData);
      const responseData = res.data;
      const apiData = responseData.data || responseData;
      const user = apiData.user;
      const token = apiData.token;
      
      if (!token) {
        toast.error('Login failed: No token received');
        dispatch(setLoading(false));
        return;
      }
      
      dispatch(setCredentials({ user: user, token: token }));
      
      // Route based on role
      const role = user?.role?.toLowerCase();
      if (role === 'admin' || role === 'super_admin') navigate('/admin/dashboard');
      else if (role === 'teacher' || role === 'staff') navigate('/user/dashboard');
      else if (role === 'student') navigate('/student/dashboard');
      else if (role === 'parent') navigate('/parent/dashboard');
      else navigate('/admin/dashboard');
      
      toast.success('Login successful!');
    } catch (err: any) {
      toast.error(err.response?.data?.message || 'Invalid credentials');
    } finally {
      dispatch(setLoading(false));
    }
  };

  const demoCredentials = mockAuthService.getDemoCredentials();

  return (
    <div className="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-50 via-purple-50 to-blue-100">
      <div className="w-full max-w-md">
        <div className="bg-white rounded-2xl shadow-2xl p-8 border border-gray-100">
          <div className="text-center mb-8">
            <div className="w-16 h-16 bg-gradient-to-br from-primary-600 to-primary-800 rounded-xl mx-auto mb-4 flex items-center justify-center">
              <span className="text-white text-2xl font-bold">S</span>
            </div>
            <h1 className="text-3xl font-bold text-gray-800">School ERP</h1>
            <p className="text-gray-500 mt-2">Sign in to your account</p>
          </div>
          <form onSubmit={handleSubmit}>
            <div className="space-y-4">
              <div>
                <label className="form-label">Username</label>
                <input
                  type="text"
                  className="form-input"
                  value={formData.username}
                  onChange={(e) => setFormData({ ...formData, username: e.target.value })}
                  placeholder="Enter username"
                  required
                />
              </div>
              <div>
                <label className="form-label">Password</label>
                <input
                  type="password"
                  className="form-input"
                  value={formData.password}
                  onChange={(e) => setFormData({ ...formData, password: e.target.value })}
                  placeholder="Enter password"
                  required
                />
              </div>
              <div className="flex items-center justify-between">
                <label className="flex items-center gap-2 text-sm text-gray-600">
                  <input type="checkbox" className="rounded" /> Remember me
                </label>
                <button 
                  type="button"
                  onClick={() => setShowDemo(!showDemo)}
                  className="text-sm text-primary-600 hover:text-primary-700"
                >
                  {showDemo ? 'Hide Demo' : 'Demo Login'}
                </button>
              </div>
              
              {showDemo && (
                <div className="bg-gray-50 rounded-lg p-3 text-sm space-y-2">
                  <p className="font-medium text-gray-700">Demo Credentials:</p>
                  <div className="grid grid-cols-2 gap-1 text-xs text-gray-600">
                    <button type="button" onClick={() => setFormData({ username: 'admin', password: 'admin123' })} className="text-left hover:text-primary-600">
                      Admin: admin / admin123
                    </button>
                    <button type="button" onClick={() => setFormData({ username: 'teacher', password: 'admin123' })} className="text-left hover:text-primary-600">
                      Teacher: teacher / admin123
                    </button>
                    <button type="button" onClick={() => setFormData({ username: 'student', password: 'admin123' })} className="text-left hover:text-primary-600">
                      Student: student / admin123
                    </button>
                    <button type="button" onClick={() => setFormData({ username: 'parent', password: 'admin123' })} className="text-left hover:text-primary-600">
                      Parent: parent / admin123
                    </button>
                  </div>
                </div>
              )}
              
              <button type="submit" className="w-full btn-primary py-3 text-base rounded-lg">
                Sign In
              </button>
            </div>
          </form>
          <p className="text-center text-sm text-gray-500 mt-6">
            Don't have an account? <Link to="/register" className="text-primary-600 hover:text-primary-700 font-medium">Register</Link>
          </p>
        </div>
      </div>
    </div>
  );
};

export default Login;
