import React, { useState, useEffect } from 'react';
import { 
  FileText, Download, Search, User, 
  BookOpen, Calendar, Printer, ChevronRight
} from 'lucide-react';
import api from '../../../services/api';
import { toast } from 'react-toastify';

interface Student {
  id: number;
  firstname: string;
  lastname: string;
  admissionNo: string;
  rollNo: string;
  class_name?: string;
  section_name?: string;
}

const CbseReportCard: React.FC = () => {
  const [students, setStudents] = useState<Student[]>([]);
  const [loading, setLoading] = useState(true);
  const [searchTerm, setSearchTerm] = useState('');
  const [selectedStudent, setSelectedStudent] = useState<Student | null>(null);

  useEffect(() => {
    fetchStudents();
  }, []);

  const fetchStudents = async () => {
    try {
      setLoading(true);
      const response = await api.get('/students');
      setStudents(response.data.data || []);
    } catch (error) {
      toast.error('Failed to load students');
    } finally {
      setLoading(false);
    }
  };

  const handleDownload = async (studentId: number) => {
    try {
      toast.info('Generating report card...');
      const response = await api.get(`/reports/cbse/report-card?studentId=${studentId}`, {
        responseType: 'blob'
      });
      
      const url = window.URL.createObjectURL(new Blob([response.data]));
      const link = document.createElement('a');
      link.href = url;
      link.setAttribute('download', `CBSE_Report_Card_${studentId}.pdf`);
      document.body.appendChild(link);
      link.click();
      link.remove();
      toast.success('Report card downloaded successfully');
    } catch (error) {
      toast.error('Failed to generate report card');
    }
  };

  const filteredStudents = students.filter(s => 
    `${s.firstname} ${s.lastname}`.toLowerCase().includes(searchTerm.toLowerCase()) ||
    s.admissionNo.toLowerCase().includes(searchTerm.toLowerCase())
  );

  return (
    <div className="p-8 bg-[#f8fafc] min-h-screen">
      <div className="flex justify-between items-center mb-8">
        <div>
          <h1 className="text-2xl font-bold text-gray-900">CBSE Report Cards</h1>
          <p className="text-gray-500 mt-1">Generate and download official CBSE standard marksheets</p>
        </div>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {/* Student Selection List */}
        <div className="lg:col-span-1 space-y-6">
          <div className="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <div className="relative mb-6">
              <Search className="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5" />
              <input 
                type="text"
                placeholder="Search student..."
                className="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4f46e5] focus:border-transparent outline-none transition-all"
                value={searchTerm}
                onChange={(e) => setSearchTerm(e.target.value)}
              />
            </div>

            <div className="space-y-2 max-h-[600px] overflow-y-auto pr-2 custom-scrollbar">
              {loading ? (
                <div className="text-center py-10">
                  <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-[#4f46e5] mx-auto"></div>
                </div>
              ) : filteredStudents.length === 0 ? (
                <div className="text-center py-10 text-gray-500">No students found</div>
              ) : (
                filteredStudents.map(student => (
                  <button
                    key={student.id}
                    onClick={() => setSelectedStudent(student)}
                    className={`w-full flex items-center justify-between p-4 rounded-xl border transition-all ${
                      selectedStudent?.id === student.id 
                      ? 'border-[#4f46e5] bg-indigo-50/50 ring-1 ring-[#4f46e5]' 
                      : 'border-transparent hover:bg-gray-50 hover:border-gray-200'
                    }`}
                  >
                    <div className="flex items-center gap-4">
                      <div className="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 font-bold">
                        {student.firstname[0]}{student.lastname[0]}
                      </div>
                      <div className="text-left">
                        <div className="font-bold text-gray-900">{student.firstname} {student.lastname}</div>
                        <div className="text-xs text-gray-500">Adm: {student.admissionNo}</div>
                      </div>
                    </div>
                    <ChevronRight className={`w-5 h-5 ${selectedStudent?.id === student.id ? 'text-[#4f46e5]' : 'text-gray-300'}`} />
                  </button>
                ))
              )}
            </div>
          </div>
        </div>

        {/* Report Card Preview / Action Area */}
        <div className="lg:col-span-2">
          {selectedStudent ? (
            <div className="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden animate-in fade-in slide-in-from-right-4 duration-300">
              <div className="p-8 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                <div className="flex items-center gap-4">
                  <div className="p-3 bg-indigo-100 rounded-2xl">
                    <FileText className="w-8 h-8 text-[#4f46e5]" />
                  </div>
                  <div>
                    <h2 className="text-xl font-bold text-gray-900">Annual Report Card</h2>
                    <p className="text-sm text-gray-500">Academic Session 2025-26</p>
                  </div>
                </div>
                <button 
                  onClick={() => handleDownload(selectedStudent.id)}
                  className="bg-[#4f46e5] text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 hover:bg-[#4338ca] transition-all shadow-lg shadow-indigo-100"
                >
                  <Download className="w-5 h-5" />
                  Download PDF
                </button>
              </div>

              <div className="p-12">
                {/* Mock Preview */}
                <div className="border-2 border-dashed border-gray-200 rounded-3xl p-12 text-center bg-gray-50/30">
                  <div className="max-w-2xl mx-auto space-y-8">
                    <div className="space-y-2">
                      <h3 className="text-2xl font-black text-gray-900 uppercase tracking-tighter">Vilsa International School</h3>
                      <p className="text-sm font-bold text-gray-500 uppercase tracking-[0.2em]">CBSE Annual Progress Report</p>
                    </div>

                    <div className="grid grid-cols-2 gap-8 text-left py-8 border-y border-gray-100">
                      <div className="space-y-3">
                        <div className="flex justify-between"><span className="text-gray-400 font-medium">Student Name:</span> <span className="font-bold">{selectedStudent.firstname} {selectedStudent.lastname}</span></div>
                        <div className="flex justify-between"><span className="text-gray-400 font-medium">Roll Number:</span> <span className="font-bold">{selectedStudent.rollNo || 'N/A'}</span></div>
                      </div>
                      <div className="space-y-3">
                        <div className="flex justify-between"><span className="text-gray-400 font-medium">Admission No:</span> <span className="font-bold">{selectedStudent.admissionNo}</span></div>
                        <div className="flex justify-between"><span className="text-gray-400 font-medium">Class & Section:</span> <span className="font-bold">10th - A</span></div>
                      </div>
                    </div>

                    <div className="space-y-4">
                      <div className="flex items-center gap-2 text-indigo-600 font-bold">
                        <BookOpen className="w-5 h-5" />
                        <span>Academic Performance Preview</span>
                      </div>
                      <div className="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        <table className="w-full text-sm">
                          <thead className="bg-gray-50">
                            <tr>
                              <th className="px-6 py-4 text-left font-bold text-gray-600">Subject</th>
                              <th className="px-6 py-4 text-center font-bold text-gray-600">Grade</th>
                              <th className="px-6 py-4 text-center font-bold text-gray-600">Result</th>
                            </tr>
                          </thead>
                          <tbody className="divide-y divide-gray-50">
                            {['English', 'Mathematics', 'Science', 'Social Science', 'Hindi'].map(sub => (
                              <tr key={sub}>
                                <td className="px-6 py-4 text-left font-medium text-gray-700">{sub}</td>
                                <td className="px-6 py-4 text-center"><span className="px-2.5 py-1 bg-green-50 text-green-700 rounded-lg font-bold">A1</span></td>
                                <td className="px-6 py-4 text-center text-gray-500">Excellent</td>
                              </tr>
                            ))}
                          </tbody>
                        </table>
                      </div>
                    </div>

                    <div className="pt-8 flex justify-between items-center">
                      <div className="flex items-center gap-4 text-gray-400">
                        <Printer className="w-5 h-5" />
                        <span className="text-xs font-medium">Ready for professional printing</span>
                      </div>
                      <div className="text-right">
                        <p className="text-[10px] font-bold text-gray-300 uppercase tracking-widest">Verified By Examination Dept</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          ) : (
            <div className="h-full min-h-[500px] bg-white rounded-2xl border border-gray-200 border-dashed flex flex-col items-center justify-center p-12 text-center shadow-sm">
              <div className="w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center mb-6">
                <User className="w-12 h-12 text-indigo-200" />
              </div>
              <h3 className="text-xl font-bold text-gray-900 mb-2">Select a Student</h3>
              <p className="text-gray-500 max-w-xs">Choose a student from the list on the left to generate and preview their CBSE report card.</p>
            </div>
          )}
        </div>
      </div>
    </div>
  );
};

export default CbseReportCard;
