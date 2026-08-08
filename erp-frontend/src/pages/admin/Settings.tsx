import React, { useState, useEffect } from 'react';

const SettingsPage: React.FC = () => {
  const [tab, setTab] = useState('general');
  const [schoolName, setSchoolName] = useState('My School');
  const [schoolEmail, setSchoolEmail] = useState('admin@school.com');
  const [schoolPhone, setSchoolPhone] = useState('+91 9876543210');
  const [schoolAddress, setSchoolAddress] = useState('123 School Road, City');
  const [academicYear, setAcademicYear] = useState('2024-2025');
  const [currency, setCurrency] = useState('₹');
  const [saving, setSaving] = useState(false);
  const [saved, setSaved] = useState(false);

  const handleSave = async () => {
    setSaving(true);
    setSaved(false);
    try {
      await new Promise(resolve => setTimeout(resolve, 500));
      setSaved(true);
      setTimeout(() => setSaved(false), 3000);
    } catch (e) {
      console.error('Save error', e);
    }
    setSaving(false);
  };

  return (
    <div>
      <h2 className="text-2xl font-bold text-gray-800 mb-6">School Settings</h2>
      
      <div className="flex gap-2 mb-6 border-b">
        {['general', 'academic', 'payment', 'email', 'sms', 'notification'].map(t => (
          <button
            key={t}
            onClick={() => setTab(t)}
            className={`px-4 py-2 font-medium capitalize ${tab === t ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500 hover:text-gray-700'}`}
          >
            {t}
          </button>
        ))}
      </div>

      {tab === 'general' && (
        <div className="bg-white rounded-lg shadow-sm p-6">
          <h3 className="text-lg font-semibold mb-4">General Settings</h3>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">School Name</label>
              <input type="text" value={schoolName} onChange={e => setSchoolName(e.target.value)} className="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">Email</label>
              <input type="email" value={schoolEmail} onChange={e => setSchoolEmail(e.target.value)} className="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">Phone</label>
              <input type="text" value={schoolPhone} onChange={e => setSchoolPhone(e.target.value)} className="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">Currency</label>
              <input type="text" value={currency} onChange={e => setCurrency(e.target.value)} className="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" />
            </div>
            <div className="md:col-span-2">
              <label className="block text-sm font-medium text-gray-700 mb-1">Address</label>
              <textarea value={schoolAddress} onChange={e => setSchoolAddress(e.target.value)} rows={3} className="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" />
            </div>
          </div>
          <div className="mt-6 flex items-center gap-3">
            <button onClick={handleSave} disabled={saving} className="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 disabled:opacity-50">
              {saving ? 'Saving...' : 'Save Changes'}
            </button>
            {saved && <span className="text-green-600">Saved successfully!</span>}
          </div>
        </div>
      )}

      {tab === 'academic' && (
        <div className="bg-white rounded-lg shadow-sm p-6">
          <h3 className="text-lg font-semibold mb-4">Academic Settings</h3>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">Academic Year</label>
              <input type="text" value={academicYear} onChange={e => setAcademicYear(e.target.value)} className="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">Number of Sections</label>
              <select className="w-full px-3 py-2 border rounded-lg">
                {[1,2,3,4,5].map(n => <option key={n} value={n}>{n} (A-E)</option>)}
              </select>
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">Classes (1-12)</label>
              <input type="number" value={12} readOnly className="w-full px-3 py-2 border rounded-lg bg-gray-50" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">Attendance Type</label>
              <select className="w-full px-3 py-2 border rounded-lg">
                <option>Daily</option>
                <option>Subject-wise</option>
              </select>
            </div>
          </div>
          <button onClick={handleSave} disabled={saving} className="mt-6 px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 disabled:opacity-50">
            {saving ? 'Saving...' : 'Save Changes'}
          </button>
        </div>
      )}

      {tab === 'payment' && (
        <div className="bg-white rounded-lg shadow-sm p-6">
          <h3 className="text-lg font-semibold mb-4">Payment Gateway Settings</h3>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">Razorpay Key ID</label>
              <input type="text" placeholder="rzp_live_xxxxx" className="w-full px-3 py-2 border rounded-lg" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">Razorpay Secret</label>
              <input type="password" placeholder="Secret key" className="w-full px-3 py-2 border rounded-lg" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">Paytm Merchant ID</label>
              <input type="text" placeholder="Merchant ID" className="w-full px-3 py-2 border rounded-lg" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">Paytm Merchant Key</label>
              <input type="password" placeholder="Merchant Key" className="w-full px-3 py-2 border rounded-lg" />
            </div>
          </div>
          <div className="mt-4">
            <label className="flex items-center gap-2">
              <input type="checkbox" className="rounded" defaultChecked />
              <span className="text-sm text-gray-700">Enable Online Fee Payment</span>
            </label>
          </div>
          <button onClick={handleSave} disabled={saving} className="mt-6 px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 disabled:opacity-50">
            {saving ? 'Saving...' : 'Save Changes'}
          </button>
        </div>
      )}

      {tab === 'email' && (
        <div className="bg-white rounded-lg shadow-sm p-6">
          <h3 className="text-lg font-semibold mb-4">Email Settings</h3>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">SMTP Host</label>
              <input type="text" placeholder="smtp.gmail.com" className="w-full px-3 py-2 border rounded-lg" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">SMTP Port</label>
              <input type="number" placeholder="587" className="w-full px-3 py-2 border rounded-lg" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">SMTP Username</label>
              <input type="text" placeholder="email@gmail.com" className="w-full px-3 py-2 border rounded-lg" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">SMTP Password</label>
              <input type="password" placeholder="App password" className="w-full px-3 py-2 border rounded-lg" />
            </div>
          </div>
          <div className="mt-4 flex gap-4">
            <label className="flex items-center gap-2"><input type="checkbox" defaultChecked className="rounded" /><span className="text-sm">Fee Receipts</span></label>
            <label className="flex items-center gap-2"><input type="checkbox" defaultChecked className="rounded" /><span className="text-sm">Attendance Alerts</span></label>
            <label className="flex items-center gap-2"><input type="checkbox" defaultChecked className="rounded" /><span className="text-sm">Exam Results</span></label>
          </div>
          <button onClick={handleSave} disabled={saving} className="mt-6 px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 disabled:opacity-50">
            {saving ? 'Saving...' : 'Save & Test'}
          </button>
        </div>
      )}

      {tab === 'sms' && (
        <div className="bg-white rounded-lg shadow-sm p-6">
          <h3 className="text-lg font-semibold mb-4">SMS Settings</h3>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">SMS Provider</label>
              <select className="w-full px-3 py-2 border rounded-lg">
                <option>Twilio</option>
                <option>Msg91</option>
                <option>TextLocal</option>
              </select>
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">API Key</label>
              <input type="password" placeholder="API key" className="w-full px-3 py-2 border rounded-lg" />
            </div>
          </div>
          <button onClick={handleSave} disabled={saving} className="mt-6 px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 disabled:opacity-50">
            {saving ? 'Saving...' : 'Save Changes'}
          </button>
        </div>
      )}

      {tab === 'notification' && (
        <div className="bg-white rounded-lg shadow-sm p-6">
          <h3 className="text-lg font-semibold mb-4">Notification Settings</h3>
          <div className="space-y-4">
            {['Fee Due Reminders', 'Attendance Absence Alert', 'Exam Schedule', 'Holiday Announcements', 'Result Publication'].map(item => (
              <div key={item} className="flex items-center justify-between py-2 border-b">
                <span className="text-gray-700">{item}</span>
                <label className="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" defaultChecked className="sr-only peer" />
                  <div className="w-11 h-6 bg-gray-200 peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
              </div>
            ))}
          </div>
          <button onClick={handleSave} disabled={saving} className="mt-6 px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 disabled:opacity-50">
            {saving ? 'Saving...' : 'Save Changes'}
          </button>
        </div>
      )}
    </div>
  );
};

export default SettingsPage;
