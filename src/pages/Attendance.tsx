import { useState, useEffect } from "react";
import { 
  Camera, 
  Clock, 
  Calendar, 
  UserCheck, 
  MapPin, 
  Activity,
  History,
  ShieldCheck,
  Smartphone,
  Server
} from "lucide-react";
import { motion } from "motion/react";
import { format } from "date-fns";

export default function Attendance() {
  const [logs, setLogs] = useState<any[]>([]);
  const [summary, setSummary] = useState({
    presentToday: 12,
    totalStaff: 15,
    lastSync: new Date().toLocaleTimeString()
  });

  useEffect(() => {
    fetchLogs();
    const interval = setInterval(fetchLogs, 5000); // Auto refresh
    return () => clearInterval(interval);
  }, []);

  const fetchLogs = () => {
    fetch("/api/attendance/logs")
      .then(res => res.json())
      .then(data => {
        if (data.length === 0) {
          // Sample if empty
          setLogs([
            { id: 1, personnel_name: "Capt. Juan Dela Cruz", type: "IN", timestamp: new Date(Date.now() - 1000 * 60 * 45).toISOString(), verification_method: "facial_recognition" },
            { id: 2, personnel_name: "Sec. Maria Santos", type: "IN", timestamp: new Date(Date.now() - 1000 * 60 * 120).toISOString(), verification_method: "facial_recognition" },
            { id: 3, personnel_name: "Tanod Kiko", type: "OUT", timestamp: new Date(Date.now() - 1000 * 3600 * 3).toISOString(), verification_method: "facial_recognition" },
          ]);
        } else {
          setLogs(data);
        }
      });
  };

  const simulateAttendance = (type: 'IN' | 'OUT') => {
    fetch("/api/iot/attendance", {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ personnel_id: 'admin-001', type })
    }).then(() => fetchLogs());
  };

  return (
    <div className="space-y-8">
      {/* Real-time Status */}
      <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div className="lg:col-span-2 space-y-6">
          <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 className="text-3xl font-black text-slate-900 tracking-tight flex items-center gap-4">
              <div className="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-blue-600/30">
                <Camera className="w-6 h-6" />
              </div>
              Live IoT Monitoring
            </h2>
            <div className="flex items-center gap-2 px-4 py-2 bg-slate-900 text-white rounded-xl text-xs font-bold uppercase tracking-widest">
              <Server className="w-4 h-4 text-blue-400" />
              ESP32-CAM Status: Online
            </div>
          </div>

          <div className="bg-slate-900 rounded-[2rem] h-[400px] relative overflow-hidden flex items-center justify-center border-b-8 border-blue-600 shadow-2xl">
             <div className="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent z-10"></div>
             {/* Simulated Camera Feed */}
             <div className="text-center z-20 space-y-6 max-w-sm px-6">
                <div className="w-24 h-24 bg-blue-600/20 border-2 border-blue-600/40 rounded-full flex items-center justify-center mx-auto relative">
                   <div className="absolute inset-0 rounded-full animate-ping bg-blue-500/20"></div>
                   <motion.div
                     animate={{ scale: [1, 1.2, 1] }}
                     transition={{ repeat: Infinity, duration: 2 }}
                   >
                     <UserCheck className="w-10 h-10 text-blue-400" />
                   </motion.div>
                </div>
                <div>
                   <h3 className="text-white text-2xl font-black tracking-tight mb-2">Scanning Environment...</h3>
                   <p className="text-slate-400 font-medium">IoT device at Barangay Hall Entrance is actively monitoring for identified personnel.</p>
                </div>
                
                {/* Simulation Controls for Demo */}
                <div className="flex gap-4">
                   <button 
                     onClick={() => simulateAttendance('IN')}
                     className="flex-1 bg-white hover:bg-slate-100 text-slate-900 py-4 rounded-2xl font-black transition-all active:scale-95 shadow-xl shadow-white/10"
                   >
                     Test IN
                   </button>
                   <button 
                     onClick={() => simulateAttendance('OUT')}
                     className="flex-1 bg-blue-600 hover:bg-blue-500 text-white py-4 rounded-2xl font-black transition-all active:scale-95 shadow-xl shadow-blue-600/20"
                   >
                     Test OUT
                   </button>
                </div>
             </div>
             
             {/* Scanning Overlays */}
             <div className="absolute top-10 left-10 w-20 h-20 border-t-4 border-l-4 border-blue-500/50 rounded-tl-3xl"></div>
             <div className="absolute top-10 right-10 w-20 h-20 border-t-4 border-r-4 border-blue-500/50 rounded-tr-3xl"></div>
             <div className="absolute bottom-10 left-10 w-20 h-20 border-b-4 border-l-4 border-blue-500/50 rounded-bl-3xl"></div>
             <div className="absolute bottom-10 right-10 w-20 h-20 border-b-4 border-r-4 border-blue-500/50 rounded-br-3xl"></div>
             <div className="absolute top-1/2 left-0 w-full h-1 bg-blue-500/20 animate-scan pointer-events-none"></div>
          </div>
        </div>

        <div className="space-y-6">
          <h3 className="font-black text-slate-900 text-xl tracking-tight">Today Summary</h3>
          <div className="space-y-4">
             {[
               { label: "Present Staff", value: summary.presentToday, total: summary.totalStaff, icon: UserCheck, color: "bg-emerald-500" },
               { label: "On Duty", value: 8, total: 10, icon: Clock, color: "bg-blue-500" },
               { label: "Alerts Today", value: 0, total: 0, icon: Activity, color: "bg-red-500" },
             ].map((item, i) => (
               <div key={i} className="bg-white p-6 rounded-[1.5rem] border border-slate-200 shadow-sm relative overflow-hidden group">
                  <div className="relative z-10 flex items-center justify-between">
                     <div className="flex flex-col">
                        <span className="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{item.label}</span>
                        <div className="flex items-baseline gap-2">
                           <span className="text-3xl font-black text-slate-900 leading-none">{item.value}</span>
                           <span className="text-slate-400 text-sm font-bold">/ {item.total}</span>
                        </div>
                     </div>
                     <div className={`${item.color} p-3 rounded-2xl text-white shadow-lg shadow-current/20`}>
                        <item.icon className="w-5 h-5" />
                     </div>
                  </div>
                  <div className="mt-4 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                     <motion.div 
                        initial={{ width: 0 }}
                        animate={{ width: `${(item.value / (item.total || 1)) * 100}%` }}
                        className={`h-full ${item.color}`}
                     ></motion.div>
                  </div>
               </div>
             ))}
          </div>

          <div className="bg-blue-50 p-6 rounded-[1.5rem] border border-blue-100 text-blue-700">
             <div className="flex items-center gap-3 mb-2">
                <ShieldCheck className="w-5 h-5" />
                <span className="font-black uppercase text-xs tracking-widest">System Integrated</span>
             </div>
             <p className="text-sm font-medium leading-relaxed">Attendance records are encrypted and synchronized with the Barangay Hall main server.</p>
          </div>
        </div>
      </div>

      {/* History Log */}
      <div className="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">
         <div className="p-8 border-b border-slate-100 flex items-center justify-between">
            <div>
               <h3 className="text-xl font-bold text-slate-900 tracking-tight mb-1">Recent Access Logs</h3>
               <p className="text-slate-400 text-sm font-medium">Automatic logging via AI-powered facial recognition</p>
            </div>
            <button className="flex items-center gap-2 px-4 py-2 bg-slate-50 text-slate-600 rounded-xl text-xs font-black uppercase tracking-widest border border-slate-100 hover:bg-slate-100 transition-colors">
               <History className="w-4 h-4" />
               Full History
            </button>
         </div>
         <div className="overflow-x-auto">
            <table className="w-full text-left">
               <thead>
                  <tr className="bg-slate-50/50">
                     <th className="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Personnel</th>
                     <th className="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                     <th className="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Time</th>
                     <th className="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Device</th>
                     <th className="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Method</th>
                  </tr>
               </thead>
               <tbody className="divide-y divide-slate-100">
                  {logs.map((log) => (
                     <tr key={log.id} className="group hover:bg-slate-50/50 transition-colors">
                        <td className="px-8 py-6">
                           <div className="flex items-center gap-4">
                              <div className="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black">
                                 {log.personnel_name?.charAt(0) || '?'}
                              </div>
                              <span className="font-bold text-slate-900">{log.personnel_name || 'Unidentified'}</span>
                           </div>
                        </td>
                        <td className="px-8 py-6">
                           <span className={`px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest ${
                              log.type === 'IN' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600'
                           }`}>
                              {log.type}
                           </span>
                        </td>
                        <td className="px-8 py-6 font-bold text-slate-600">
                           {format(new Date(log.timestamp), 'hh:mm:ss a')}
                        </td>
                        <td className="px-8 py-6">
                           <div className="flex items-center gap-2 text-slate-400">
                              <Smartphone className="w-4 h-4" />
                              <span className="text-xs font-medium">Entrance_Main</span>
                           </div>
                        </td>
                        <td className="px-8 py-6">
                           <span className="text-xs font-bold text-blue-500 bg-blue-50 px-3 py-1 rounded-lg">
                              {log.verification_method === 'facial_recognition' ? 'AI Vision' : 'Manual'}
                           </span>
                        </td>
                     </tr>
                  ))}
               </tbody>
            </table>
         </div>
      </div>
    </div>
  );
}
