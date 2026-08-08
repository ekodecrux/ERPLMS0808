import React, { useState } from 'react';
import { useNavigate, Link } from 'react-router-dom';
import { toast } from 'react-toastify';
import { authService } from '../../services/auth';

const Register: React.FC = () => {
  const navigate = useNavigate();
  const [formData, setFormData] = useState({
    username: '', password: '', confirmPassword: '',
    firstname: '', middlename: '', lastname: '', email: '', mobileno: '',
    gender: 'male', dob: '', address: '', city: '', state: '', role: 'teacher',
  });

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (formData.password !== formData.confirmPassword) {
      toast.error('Passwords do not match');
      return;
    }
    try {
      await authService.register(formData);
      toast.success('Registration successful! Please login.');
      navigate('/login');
    } catch (err: any) {
      toast.error(err.response?.data?.message || 'Registration failed');
    }
  };

  return (
    <div className="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
      <div className="w-full max-w-lg">
        <div className="bg-white rounded-2xl shadow-xl p-8">
          <h1 className="text-2xl font-bold text-gray-800 text-center mb-6">Create Account</h1>
          <form onSubmit={handleSubmit} className="space-y-4">
            <div className="grid grid-cols-2 gap-4">
              <div><label className="form-label">First Name</label><input type="text" className="form-input" value={formData.firstname} onChange={(e) => setFormData({...formData, firstname: e.target.value})} required /></div>
              <div><label className="form-label">Middle Name</label><input type="text" className="form-input" value={formData.middlename} onChange={(e) => setFormData({...formData, middlename: e.target.value})} /></div>
            </div>
            <div className="grid grid-cols-2 gap-4">
              <div><label className="form-label">Last Name</label><input type="text" className="form-input" value={formData.lastname} onChange={(e) => setFormData({...formData, lastname: e.target.value})} required /></div>
              <div><label className="form-label">Role</label>
                <select className="form-input" value={formData.role} onChange={(e) => setFormData({...formData, role: e.target.value})}>
                  <option value="teacher">Teacher</option>
                  <option value="staff">Staff</option>
                  <option value="accountant">Accountant</option>
                  <option value="librarian">Librarian</option>
                </select>
              </div>
            </div>
            <div><label className="form-label">Username</label><input type="text" className="form-input" value={formData.username} onChange={(e) => setFormData({...formData, username: e.target.value})} required /></div>
            <div className="grid grid-cols-2 gap-4">
              <div><label className="form-label">Password</label><input type="password" className="form-input" value={formData.password} onChange={(e) => setFormData({...formData, password: e.target.value})} required /></div>
              <div><label className="form-label">Confirm Password</label><input type="password" className="form-input" value={formData.confirmPassword} onChange={(e) => setFormData({...formData, confirmPassword: e.target.value})} required /></div>
            </div>
            <div className="grid grid-cols-2 gap-4">
              <div><label className="form-label">Email</label><input type="email" className="form-input" value={formData.email} onChange={(e) => setFormData({...formData, email: e.target.value})} /></div>
              <div><label className="form-label">Mobile</label><input type="text" className="form-input" value={formData.mobileno} onChange={(e) => setFormData({...formData, mobileno: e.target.value})} /></div>
            </div>
            <button type="submit" className="w-full btn-primary py-3">Register</button>
          </form>
          <p className="text-center text-sm text-gray-500 mt-4">
            Already have an account? <Link to="/login" className="text-primary-500">Sign In</Link>
          </p>
        </div>
      </div>
    </div>
  );
};

export default Register;
