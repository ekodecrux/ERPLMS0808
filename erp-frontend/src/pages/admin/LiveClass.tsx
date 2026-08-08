import React, { useState, useEffect } from 'react';
import { 
  Globe, Plus, Video, Calendar, Clock, 
  MoreVertical, ExternalLink, Trash2, 
  Cloud, HardDrive, Search, Filter, X
} from 'lucide-react';
import api from '../../services/api';
import { toast } from 'react-toastify';
import { format } from 'date-fns';

interface LiveClass {
  id: number;
  title: string;
  description: string;
  startTime: string;
  duration: number;
  platform: string;
  meetingUrl: string;
  status: string;
  recordingStorage: string;
  recordingUrl: string;
}

const LiveClass: React.FC = () => {
  const [classes, setClasses] = useState<LiveClass[]>([]);
  const [showModal, setShowModal] = useState(false);
  const [loading, setLoading] = useState(true);
  const [formData, setFormData] = useState({
    title: '',
    description: '',
    startTime: '',
    duration: 40,
    platform: 'Google Meet',
    recordingStorage: 'Cloud Storage'
  });

  const fetchClasses = async () => {
    try {
      setLoading(true);
      const response = await api.get('/live-classes');
      setClasses(response.data.data || []);
    } catch (error) {
      toast.error('Failed to load live classes');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchClasses();
  }, []);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      await api.post('/live-classes', formData);
      toast.success('Live class scheduled successfully');
      setShowModal(false);
      setFormData({
        title: '',
        description: '',
        startTime: '',
        duration: 40,
        platform: 'Google Meet',
        recordingStorage: 'Cloud Storage'
      });
      fetchClasses();
    } catch (error) {
      toast.error('Failed to schedule class');
    }
  };

  const handleDelete = async (id: number) => {
    if (window.confirm('Are you sure you want to delete this class?')) {
      try {
        await api.delete(`/live-classes/${id}`);
        toast.success('Class deleted');
        fetchClasses();
      } catch (error) {
        toast.error('Failed to delete class');
      }
    }
  };

  return (
    <div className="p-8 bg-[#f8fafc] min-h-screen">
      <div className="flex justify-between items-center mb-8">
        <div>
          <h1 className="text-2xl font-bold text-gray-900">Live Classes</h1>
          <p className="text-gray-500 mt-1">Schedule and manage your online lessons</p>
        </div>
        <button 
          onClick={() => setShowModal(true)}
          className="bg-[#4f46e5] text-white px-5 py-2.5 rounded-lg font-medium flex items-center gap-2 hover:bg-[#4338ca] transition-colors shadow-sm"
        >
          <Plus className="w-5 h-5" />
          Schedule Class
        </button>
      </div>

      {loading ? (
        <div className="flex justify-center items-center h-64">
          <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-[#4f46e5]"></div>
        </div>
      ) : classes.length === 0 ? (
        <div className="bg-white rounded-2xl border border-gray-200 p-20 text-center shadow-sm">
          <div className="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <Video className="w-10 h-10 text-gray-300" />
          </div>
          <h3 className="text-lg font-semibold text-gray-900 mb-2">No live classes scheduled yet</h3>
          <p className="text-gray-500 max-w-xs mx-auto mb-8">Get started by scheduling your first online session for your students.</p>
          <button 
            onClick={() => setShowModal(true)}
            className="text-[#4f46e5] font-medium hover:underline"
          >
            Schedule your first class
          </button>
        </div>
      ) : (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {classes.map((cls) => (
            <div key={cls.id} className="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition-shadow">
              <div className="p-6">
                <div className="flex justify-between items-start mb-4">
                  <div className="bg-blue-50 p-2.5 rounded-xl">
                    <Video className="w-6 h-6 text-blue-600" />
                  </div>
                  <div className="flex items-center gap-2">
                    <span className="px-3 py-1 bg-green-50 text-green-700 text-xs font-bold rounded-full uppercase tracking-wider">
                      {cls.status}
                    </span>
                    <button 
                      onClick={() => handleDelete(cls.id)}
                      className="text-gray-400 hover:text-red-600 transition-colors"
                    >
                      <Trash2 className="w-5 h-5" />
                    </button>
                  </div>
                </div>
                
                <h3 className="text-lg font-bold text-gray-900 mb-2">{cls.title}</h3>
                <p className="text-gray-500 text-sm mb-6 line-clamp-2">{cls.description}</p>
                
                <div className="space-y-3 mb-6">
                  <div className="flex items-center gap-3 text-sm text-gray-600">
                    <Calendar className="w-4 h-4 text-gray-400" />
                    {cls.startTime ? format(new Date(cls.startTime), 'PPP') : 'N/A'}
                  </div>
                  <div className="flex items-center gap-3 text-sm text-gray-600">
                    <Clock className="w-4 h-4 text-gray-400" />
                    {cls.startTime ? format(new Date(cls.startTime), 'p') : 'N/A'} ({cls.duration} mins)
                  </div>
                  <div className="flex items-center gap-3 text-sm text-gray-600">
                    {cls.recordingStorage === 'Cloud Storage' ? (
                      <Cloud className="w-4 h-4 text-blue-400" />
                    ) : (
                      <HardDrive className="w-4 h-4 text-orange-400" />
                    )}
                    Storage: {cls.recordingStorage}
                  </div>
                </div>

                <div className="flex gap-3 pt-4 border-t border-gray-100">
                  <a 
                    href={cls.meetingUrl} 
                    target="_blank" 
                    rel="noopener noreferrer"
                    className="flex-1 bg-gray-50 text-gray-700 py-2.5 rounded-xl text-sm font-bold flex items-center justify-center gap-2 hover:bg-gray-100 transition-colors"
                  >
                    Join Class
                    <ExternalLink className="w-4 h-4" />
                  </a>
                </div>
              </div>
            </div>
          ))}
        </div>
      )}

      {/* Modal */}
      {showModal && (
        <div className="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
          <div className="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
            <div className="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
              <h2 className="text-xl font-bold text-gray-900">Schedule Live Class</h2>
              <button onClick={() => setShowModal(false)} className="text-gray-400 hover:text-gray-600">
                <X className="w-6 h-6" />
              </button>
            </div>
            
            <form onSubmit={handleSubmit} className="p-8">
              <div className="space-y-5">
                <div>
                  <label className="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Class Title</label>
                  <input
                    type="text"
                    required
                    className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4f46e5] focus:border-transparent outline-none transition-all"
                    placeholder="e.g. Mathematics - Algebra"
                    value={formData.title}
                    onChange={(e) => setFormData({...formData, title: e.target.value})}
                  />
                </div>
                
                <div>
                  <label className="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Description</label>
                  <textarea
                    className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4f46e5] focus:border-transparent outline-none transition-all h-24 resize-none"
                    value={formData.description}
                    onChange={(e) => setFormData({...formData, description: e.target.value})}
                  />
                </div>

                <div className="grid grid-cols-2 gap-4">
                  <div>
                    <label className="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Start Time</label>
                    <input
                      type="datetime-local"
                      required
                      className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4f46e5] focus:border-transparent outline-none transition-all"
                      value={formData.startTime}
                      onChange={(e) => setFormData({...formData, startTime: e.target.value})}
                    />
                  </div>
                  <div>
                    <label className="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Duration (Mins)</label>
                    <input
                      type="number"
                      required
                      className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4f46e5] focus:border-transparent outline-none transition-all"
                      value={formData.duration}
                      onChange={(e) => setFormData({...formData, duration: parseInt(e.target.value)})}
                    />
                  </div>
                </div>

                <div className="grid grid-cols-2 gap-4">
                  <div>
                    <label className="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Platform</label>
                    <select
                      className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4f46e5] focus:border-transparent outline-none transition-all appearance-none bg-white"
                      value={formData.platform}
                      onChange={(e) => setFormData({...formData, platform: e.target.value})}
                    >
                      <option>Google Meet</option>
                      <option>Zoom</option>
                    </select>
                  </div>
                  <div>
                    <label className="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Storage</label>
                    <select
                      className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4f46e5] focus:border-transparent outline-none transition-all appearance-none bg-white"
                      value={formData.recordingStorage}
                      onChange={(e) => setFormData({...formData, recordingStorage: e.target.value})}
                    >
                      <option>Cloud Storage</option>
                      <option>Client Local</option>
                    </select>
                  </div>
                </div>
              </div>

              <button
                type="submit"
                className="w-full mt-8 bg-[#4f46e5] text-white py-4 rounded-xl font-bold text-lg hover:bg-[#4338ca] transition-all shadow-lg shadow-indigo-100"
              >
                Create Live Class
              </button>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

export default LiveClass;
