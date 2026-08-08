import React from 'react';
import { 
  Users, CreditCard, CalendarCheck, GraduationCap, FileBadge, 
  Bus, Hotel, BookOpen, Settings, MessageSquare, BookMarked, 
  Video, Globe, Users2, Building2, TrendingDown, TrendingUp, 
  ShoppingBag, Library, Globe2, Plus, CheckCircle2, DollarSign,
  UserPlus, FileText, BellRing
} from 'lucide-react';
import { 
  PieChart, Pie, Cell, ResponsiveContainer, 
  BarChart, Bar, XAxis, YAxis, Tooltip, Legend 
} from 'recharts';

const Dashboard: React.FC = () => {
  const modules = [
    { icon: LayoutDashboard, label: 'Dashboard', color: 'bg-blue-600', iconColor: 'text-white' },
    { icon: Users, label: 'Student Module', color: 'bg-white', iconColor: 'text-blue-600' },
    { icon: CreditCard, label: 'Fee Module', color: 'bg-white', iconColor: 'text-orange-500' },
    { icon: CalendarCheck, label: 'Attendance', color: 'bg-white', iconColor: 'text-green-500' },
    { icon: GraduationCap, label: 'Exam Module', color: 'bg-white', iconColor: 'text-red-500' },
    { icon: FileBadge, label: 'Certificate & ID Card', color: 'bg-white', iconColor: 'text-blue-400' },
    { icon: Bus, label: 'Transport', color: 'bg-white', iconColor: 'text-blue-600' },
    { icon: Hotel, label: 'Hostel', color: 'bg-white', iconColor: 'text-yellow-600' },
    { icon: BookOpen, label: 'Homework', color: 'bg-white', iconColor: 'text-purple-600' },
    { icon: Settings, label: 'System Settings', color: 'bg-white', iconColor: 'text-gray-600' },
    { icon: MessageSquare, label: 'Message', color: 'bg-white', iconColor: 'text-blue-500' },
    { icon: BookMarked, label: 'Class & Subject', color: 'bg-white', iconColor: 'text-blue-600' },
    { icon: Video, label: 'Video & Notes', color: 'bg-white', iconColor: 'text-blue-700' },
    { icon: Globe, label: 'Live Class', color: 'bg-white', iconColor: 'text-orange-600' },
    { icon: Users2, label: 'Staff & Salary', color: 'bg-white', iconColor: 'text-blue-500' },
    { icon: Building2, label: 'Front Office', color: 'bg-white', iconColor: 'text-red-400' },
    { icon: TrendingDown, label: 'Expenses', color: 'bg-white', iconColor: 'text-blue-600' },
    { icon: TrendingUp, label: 'Income', color: 'bg-white', iconColor: 'text-purple-500' },
    { icon: ShoppingBag, label: 'Store', color: 'bg-white', iconColor: 'text-purple-600' },
    { icon: Library, label: 'Library', color: 'bg-white', iconColor: 'text-blue-500' },
    { icon: Globe2, label: 'Website Settings', color: 'bg-white', iconColor: 'text-gray-500' },
  ];

  const feeData = [
    { label: 'TOTAL FEE', value: '₹10,000', paid: '₹0', due: '₹10,000', color: 'bg-blue-600', icon: Users },
    { label: 'TUITION FEE', value: '₹10,000', paid: '₹0', due: '₹10,000', color: 'bg-green-600', icon: GraduationCap },
    { label: 'TRANSPORT FEE', value: '₹0', paid: '₹0', due: '₹0', color: 'bg-orange-500', icon: Bus },
    { label: 'HOSTEL FEE', value: '₹0', paid: '₹0', due: '₹0', color: 'bg-purple-600', icon: Hotel },
  ];

  const chartData = [
    { name: 'UNPAID', value: 100, color: '#ef4444' },
    { name: 'PARTIAL', value: 0, color: '#f59e0b' },
    { name: 'PAID', value: 0, color: '#10b981' },
  ];

  return (
    <div className="p-6 space-y-6 animate-fadeIn">
      {/* Module Grid */}
      <div className="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-10 gap-4">
        {modules.map((mod, i) => (
          <div key={i} className="flex flex-col items-center group cursor-pointer">
            <div className={`w-12 h-12 rounded-xl flex items-center justify-center shadow-sm border border-gray-100 transition-all group-hover:scale-110 ${mod.color}`}>
              <mod.icon size={20} className={mod.iconColor} />
            </div>
            <span className="text-[10px] font-bold text-gray-600 mt-2 text-center leading-tight uppercase tracking-tighter">{mod.label}</span>
          </div>
        ))}
      </div>

      {/* Fee Cards */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {feeData.map((fee, i) => (
          <div key={i} className="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-md transition-shadow">
            <div className="flex items-center gap-4">
              <div className={`w-12 h-12 rounded-xl flex items-center justify-center text-white ${fee.color}`}>
                <fee.icon size={24} />
              </div>
              <div>
                <p className="text-[10px] font-bold text-gray-400 uppercase tracking-wider">{fee.label}</p>
                <h3 className="text-xl font-bold text-gray-800">{fee.value}</h3>
              </div>
            </div>
            <div className="mt-6 flex justify-between text-[11px] font-bold">
              <span className="text-green-600">Paid: {fee.paid}</span>
              <span className="text-red-500">Due: {fee.due}</span>
            </div>
            <div className="mt-2 h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
              <div className={`h-full ${fee.color}`} style={{ width: '0%' }}></div>
            </div>
          </div>
        ))}
      </div>

      {/* Summary Row */}
      <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
        {[
          { label: 'FEES AWAITING PAYMENT', value: '0/0', icon: CreditCard, color: 'text-blue-600' },
          { label: 'CONVERTED LEADS', value: '0/0', icon: UserPlus, color: 'text-purple-600' },
          { label: 'STAFF PRESENT TODAY', value: '0/3', icon: Users2, color: 'text-indigo-600' },
          { label: 'STUDENT PRESENT TODAY', value: '0/2', icon: Users, color: 'text-blue-500' },
        ].map((item, i) => (
          <div key={i} className="bg-white rounded-xl p-4 shadow-sm border border-gray-50 flex items-center justify-between">
            <div className="flex items-center gap-3">
              <item.icon size={18} className={item.color} />
              <span className="text-[10px] font-bold text-gray-500 uppercase">{item.label}</span>
            </div>
            <span className="text-sm font-bold text-gray-800">{item.value}</span>
          </div>
        ))}
      </div>

      {/* Charts Row */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {[
          { title: 'Fees Overview', data: chartData },
          { title: 'Enquiry Overview', data: [{ name: 'ACTIVE', value: 0, color: '#3b82f6' }, { name: 'WON', value: 0, color: '#10b981' }, { name: 'PASSIVE', value: 0, color: '#f59e0b' }, { name: 'LOST', value: 0, color: '#ef4444' }, { name: 'DEAD', value: 0, color: '#4b5563' }] },
          { title: 'Library Overview', data: [{ name: 'DUE FOR RETURN', value: 0, color: '#ef4444' }, { name: 'RETURNED', value: 0, color: '#10b981' }, { name: 'ISSUED OUT OF', value: 0, color: '#f59e0b' }, { name: 'AVAILABLE OUT OF', value: 0, color: '#3b82f6' }] },
          { title: 'Student Today Attendance', isGauge: true },
        ].map((chart, i) => (
          <div key={i} className="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 min-h-[300px] flex flex-col">
            <h4 className="text-sm font-bold text-gray-800 mb-6">{chart.title}</h4>
            <div className="flex-1 flex items-center justify-center relative">
              {chart.isGauge ? (
                <div className="text-center">
                  <div className="w-32 h-32 rounded-full border-[12px] border-gray-100 border-t-green-500 flex flex-col items-center justify-center">
                    <span className="text-2xl font-bold text-gray-800">322</span>
                    <span className="text-[10px] text-gray-400 font-medium">Total Students</span>
                  </div>
                  <div className="mt-4 space-y-1 text-[10px] font-bold text-left">
                    <div className="flex justify-between items-center"><div className="flex items-center gap-2"><div className="w-2 h-2 rounded-full bg-green-500"></div><span>Present</span></div><span>322 (100%)</span></div>
                    <div className="flex justify-between items-center"><div className="flex items-center gap-2"><div className="w-2 h-2 rounded-full bg-yellow-500"></div><span>Late</span></div><span>0 (0%)</span></div>
                    <div className="flex justify-between items-center"><div className="flex items-center gap-2"><div className="w-2 h-2 rounded-full bg-red-500"></div><span>Absent</span></div><span>0 (0%)</span></div>
                  </div>
                </div>
              ) : (
                <div className="w-full h-full flex flex-col">
                  <div className="flex-1">
                    <ResponsiveContainer width="100%" height="100%">
                      <PieChart>
                        <Pie data={chart.data || []} innerRadius={45} outerRadius={60} paddingAngle={5} dataKey="value">
                          {(chart.data || []).map((entry: any, index: number) => (
                            <Cell key={`cell-${index}`} fill={entry.color} />
                          ))}
                        </Pie>
                      </PieChart>
                    </ResponsiveContainer>
                  </div>
                  <div className="mt-4 space-y-1">
                    {(chart.data || []).map((entry: any, index: number) => (
                      <div key={index} className="flex justify-between items-center text-[10px] font-bold">
                        <div className="flex items-center gap-2">
                          <div className="w-2 h-2 rounded-full" style={{ backgroundColor: entry.color }}></div>
                          <span className="text-gray-500 uppercase">{entry.name}</span>
                        </div>
                        <span className="text-gray-800">0%</span>
                      </div>
                    ))}
                  </div>
                </div>
              )}
            </div>
          </div>
        ))}
      </div>

      {/* Bottom Row */}
      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div className="lg:col-span-2 bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
          <h4 className="text-sm font-bold text-gray-800 mb-6">Quick Links</h4>
          <div className="grid grid-cols-2 sm:grid-cols-5 gap-4">
            {[
              { icon: UserPlus, label: 'Add Student', color: 'text-blue-600' },
              { icon: CalendarCheck, label: 'Take Attendance', color: 'text-green-600' },
              { icon: DollarSign, label: 'Collect Fee', color: 'text-purple-600' },
              { icon: Plus, label: 'Add Homework', color: 'text-orange-600' },
              { icon: FileText, label: 'Create Notice', color: 'text-red-600' },
            ].map((link, i) => (
              <button key={i} className="flex flex-col items-center gap-2 p-3 rounded-xl hover:bg-gray-50 transition-colors border border-gray-50">
                <link.icon size={20} className={link.color} />
                <span className="text-[10px] font-bold text-gray-600 text-center">{link.label}</span>
              </button>
            ))}
          </div>
          
          <div className="mt-8">
            <h4 className="text-sm font-bold text-gray-800 mb-4">Recent Activities</h4>
            <div className="space-y-4">
              <div className="flex items-start gap-3 p-3 bg-blue-50/50 rounded-xl border border-blue-100">
                <div className="p-2 bg-blue-100 rounded-lg text-blue-600">
                  <Globe size={16} />
                </div>
                <div className="flex-1">
                  <div className="flex justify-between items-start">
                    <p className="text-xs font-bold text-gray-800">Welcome to Instant Experts ERP</p>
                    <span className="text-[10px] text-gray-400 font-medium">10:30 AM</span>
                  </div>
                  <p className="text-[10px] text-gray-500 mt-0.5">System initialized successfully</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div className="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
          <div className="flex justify-between items-center mb-6">
            <h4 className="text-sm font-bold text-gray-800">Calendar</h4>
            <span className="text-xs font-bold text-gray-500">May 2025</span>
          </div>
          <div className="grid grid-cols-7 gap-2 text-center text-[10px] font-bold">
            {['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'].map(d => (
              <div key={d} className="text-gray-400 py-2">{d}</div>
            ))}
            {Array.from({ length: 31 }, (_, i) => (
              <div key={i} className={`py-2 rounded-lg cursor-pointer hover:bg-blue-50 transition-colors ${i + 1 === 8 ? 'bg-blue-600 text-white' : 'text-gray-600'}`}>
                {i + 1}
              </div>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
};

const LayoutDashboard = LayoutDashboardIcon;
function LayoutDashboardIcon(props: any) {
  return (
    <svg
      {...props}
      xmlns="http://www.w3.org/2000/svg"
      width="24"
      height="24"
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      strokeWidth="2"
      strokeLinecap="round"
      strokeLinejoin="round"
    >
      <rect width="7" height="9" x="3" y="3" rx="1" />
      <rect width="7" height="5" x="14" y="3" rx="1" />
      <rect width="7" height="9" x="14" y="12" rx="1" />
      <rect width="7" height="5" x="3" y="16" rx="1" />
    </svg>
  );
}

export default Dashboard;
