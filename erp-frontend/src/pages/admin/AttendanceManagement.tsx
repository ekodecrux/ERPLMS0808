import React, { useState } from 'react';
import { toast } from 'react-toastify';
import { attendanceService } from '../../services/attendance';

const AttendanceManagement: React.FC = () => {
  const [classId, setClassId] = useState('1');
  const [sectionId, setSectionId] = useState('1');
  const [date, setDate] = useState(new Date().toISOString().split('T')[0]);
  const [students, setStudents] = useState<any[]>([]);
  const [attendance, setAttendance] = useState<Record<number, string>>({});

  const loadStudents = async () => {
    try {
      const res = await attendanceService.getAttendance(Number(classId), Number(sectionId), date);
      setStudents(res.data?.data || []);
    } catch { toast.error('Failed to load students'); }
  };

  const markAll = (status: string) => {
    const marks: Record<number, string> = {};
    students.forEach((s: any) => { marks[s.id] = status; });
    setAttendance(marks);
  };

  const submitAttendance = async () => {
    try {
      await attendanceService.markAttendance({ classId, sectionId, attendanceDate: date, attendance: Object.entries(attendance).map(([id, status]) => ({ studentId: Number(id), status })) });
      toast.success('Attendance marked successfully');
    } catch { toast.error('Failed to mark attendance'); }
  };

  return (
    <div>
      <h2 className="text-2xl font-bold text-gray-800 mb-6">Attendance</h2>

      <div className="card mb-6">
        <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div><label className="form-label">Class</label><select className="form-input" value={classId} onChange={(e) => setClassId(e.target.value)}>{Array.from({length: 12}, (_, i) => <option key={i} value={i+1}>Class {i+1}</option>)}</select></div>
          <div><label className="form-label">Section</label><select className="form-input" value={sectionId} onChange={(e) => setSectionId(e.target.value)}><option value="1">A</option><option value="2">B</option><option value="3">C</option></select></div>
          <div><label className="form-label">Date</label><input type="date" className="form-input" value={date} onChange={(e) => setDate(e.target.value)} /></div>
          <div className="flex items-end"><button onClick={loadStudents} className="btn-primary w-full">Load Students</button></div>
        </div>
      </div>

      {students.length > 0 && (
        <div className="card">
          <div className="flex items-center justify-between mb-4">
            <h3 className="text-lg font-semibold">Mark Attendance - {date}</h3>
            <div className="flex gap-2">
              <button onClick={() => markAll('present')} className="btn-success text-sm">Mark All Present</button>
              <button onClick={() => markAll('absent')} className="btn-danger text-sm">Mark All Absent</button>
              <button onClick={submitAttendance} className="btn-primary">Submit</button>
            </div>
          </div>
          <div className="overflow-x-auto">
            <table className="data-table">
              <thead><tr><th>Roll No.</th><th>Name</th><th>Status</th><th>Remark</th></tr></thead>
              <tbody>
                {students.map((student: any) => (
                  <tr key={student.id}>
                    <td>{student.rollNo}</td>
                    <td>{student.firstname} {student.lastname}</td>
                    <td>
                      <select className="form-input w-auto text-sm" value={attendance[student.id] || ''} onChange={(e) => setAttendance({...attendance, [student.id]: e.target.value})}>
                        <option value="">--</option>
                        <option value="present">Present</option>
                        <option value="absent">Absent</option>
                        <option value="late">Late</option>
                        <option value="half-day">Half Day</option>
                      </select>
                    </td>
                    <td><input className="form-input text-sm" placeholder="Optional remark" /></td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>
      )}
    </div>
  );
};

export default AttendanceManagement;
