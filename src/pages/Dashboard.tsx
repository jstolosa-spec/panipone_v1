import { useEffect, useState } from "react";
import { useAuth } from "../hooks/useAuth";
import { 
  Users, 
  FileCheck, 
  MapPin, 
  TrendingUp, 
  AlertCircle,
  Activity,
  UserPlus,
  Calendar
} from "lucide-react";
import { motion } from "motion/react";
import { 
  BarChart, 
  Bar, 
  XAxis, 
  YAxis, 
  CartesianGrid, 
  Tooltip, 
  ResponsiveContainer, 
  LineChart, 
  Line,
  Cell,
  PieChart,
  Pie
} from "recharts";

export default function Dashboard() {
  const { user } = useAuth();
  const [stats, setStats] = useState<any>(null);

  useEffect(() => {
    const fetchStats = async () => {
      try {
        const res = await fetch("/api/stats", {
          headers: {
            "Authorization": `Bearer ${localStorage.getItem('token')}`
          }
        });
        const data = await res.json();
        setStats(data);
      } catch (err) {
        console.error(err);
      }
    };
    fetchStats();
  }, []);

  const [chatInput, setChatInput] = useState("");
  const [chatMessages, setChatMessages] = useState([
    { role: 'ai', text: "Captain, attendance is currently at 94%. Today's clearance requests are mostly from Zone 4. Shall I prioritize those?" },
    { role: 'user', text: "Yes, focus on Zone 4 clearances for now." }
  ]);
  const [isAiProcessing, setIsAiProcessing] = useState(false);

  const handleAiChat = async () => {
    if (!chatInput.trim() || isAiProcessing) return;
    
    const userMsg = chatInput;
    setChatMessages(prev => [...prev, { role: 'user', text: userMsg }]);
    setChatInput("");
    setIsAiProcessing(true);

    try {
      const res = await fetch("/api/ai/chat", {
        method: "POST",
        headers: { 
          "Content-Type": "application/json",
          "Authorization": `Bearer ${localStorage.getItem('token')}`
        },
        body: JSON.stringify({ message: userMsg, context: "official" }),
      });
      const data = await res.json();
      setChatMessages(prev => [...prev, { role: 'ai', text: data.text }]);
    } catch (err) {
      console.error(err);
    } finally {
      setIsAiProcessing(false);
    }
  };

  if (!stats) return <div className="p-8 text-slate-400 font-medium">Analyzing data...</div>;

  const COLORS = ['#3b82f6', '#ec4899'];

  return (
    <div className="space-y-4 pb-8">
      {/* Stats Grid */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {[
          { label: "Total Population", value: stats.totalResidents, icon: Users, color: "bg-blue-50", text: "text-blue-700", trend: "+1.2%" },
          { label: "Pending Clearance", value: stats.pendingReports, icon: FileCheck, color: "bg-green-50", text: "text-green-700", trend: "High" },
          { label: "Active Blotters", value: "03", icon: AlertCircle, color: "bg-red-50", text: "text-red-700", trend: "Stable" },
          { label: "Service Experts", value: stats.totalBusinesses, icon: MapPin, color: "bg-purple-50", text: "text-purple-700", trend: "Active" },
        ].map((stat, i) => (
          <motion.div
            initial={{ opacity: 0, y: 10 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ delay: i * 0.05 }}
            key={stat.label}
            className="bg-white p-3 rounded-lg border border-slate-200 flex items-center gap-4 shadow-sm"
          >
            <div className={`w-10 h-10 rounded ${stat.color} flex items-center justify-center text-lg`}>
              <stat.icon className={`w-5 h-5 ${stat.text}`} />
            </div>
            <div>
              <p className="text-[11px] font-medium text-slate-500 uppercase tracking-wider">{stat.label}</p>
              <p className="text-xl font-bold text-slate-800">{stat.value.toLocaleString()}</p>
            </div>
            <div className={`ml-auto text-[10px] font-bold font-mono px-1.5 py-0.5 rounded ${
              stat.trend === 'High' ? 'text-orange-500 bg-orange-50' : 
              stat.trend === 'Stable' ? 'text-slate-400 bg-slate-50' : 'text-blue-500 bg-blue-50'
            }`}>
              {stat.trend}
            </div>
          </motion.div>
        ))}
      </div>

      <div className="grid grid-cols-12 gap-4">
        {/* IoT Attendance */}
        <div className="col-span-12 lg:col-span-4 bg-white rounded-xl border border-slate-200 flex flex-col overflow-hidden">
          <div className="p-3 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h3 className="text-[10px] font-black uppercase text-slate-600 tracking-wider">IoT: Facial Attendance</h3>
            <span className="px-2 py-0.5 rounded-full bg-green-100 text-green-700 text-[9px] font-black">LIVE</span>
          </div>
          <div className="p-4 flex-1 flex flex-col gap-3">
            <div className="h-40 bg-slate-900 rounded-lg relative overflow-hidden flex items-center justify-center text-white text-xs iot-scan">
              <div className="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
              <div className="absolute top-2 left-2 flex gap-1 items-center">
                <span className="w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>
                <span className="uppercase text-[9px] font-bold opacity-70">CAM_01_ENTRANCE</span>
              </div>
              <div className="border-2 border-blue-500/50 w-24 h-24 rounded"></div>
              <div className="absolute bottom-2 left-2">
                <p className="font-mono text-[10px] text-blue-400">MATCH: STAFF_GONZALES (98.4%)</p>
              </div>
            </div>
            <div className="space-y-2">
              <p className="text-[10px] font-black text-slate-400 uppercase tracking-widest">Activity Log</p>
              <div className="space-y-1 font-mono text-[10px]">
                <div className="flex justify-between py-1 border-b border-slate-50">
                  <span className="text-slate-600 font-medium">Maria Gonzales</span>
                  <span className="text-blue-600 font-bold">14:41:02</span>
                </div>
                <div className="flex justify-between py-1 border-b border-slate-50">
                  <span className="text-slate-600 font-medium">Juan Dela Cruz</span>
                  <span className="text-slate-400">14:38:55</span>
                </div>
                <div className="flex justify-between py-1 border-b border-slate-50">
                  <span className="text-slate-600 font-medium">Pedro Penduko</span>
                  <span className="text-slate-400">14:35:12</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        {/* Attendance Trend */}
        <div className="col-span-12 lg:col-span-8 bg-white rounded-xl border border-slate-200 flex flex-col overflow-hidden">
          <div className="p-3 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h3 className="text-[10px] font-black uppercase text-slate-600 tracking-wider">Demographic Metrics</h3>
            <div className="flex gap-2">
              <span className="text-[10px] text-slate-400 flex items-center gap-1 font-bold"><div className="w-2 h-2 bg-blue-500 rounded-sm"></div> MALE</span>
              <span className="text-[10px] text-slate-400 flex items-center gap-1 font-bold"><div className="w-2 h-2 bg-pink-500 rounded-sm"></div> FEMALE</span>
            </div>
          </div>
          <div className="p-4 flex-1 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="h-48">
              <ResponsiveContainer width="100%" height="100%">
                <LineChart data={stats.attendanceTrend}>
                  <CartesianGrid strokeDasharray="3 3" vertical={false} stroke="#f1f5f9" />
                  <XAxis dataKey="day" axisLine={false} tickLine={false} tick={{ fill: '#94a3b8', fontSize: 10, fontWeight: 700 }} />
                  <YAxis axisLine={false} tickLine={false} tick={{ fill: '#94a3b8', fontSize: 10, fontWeight: 700 }} />
                  <Tooltip 
                    contentStyle={{ borderRadius: '8px', border: '1px solid #e2e8f0', boxShadow: '0 4px 6px -1px rgb(0 0 0 / 0.1)', fontSize: '10px' }}
                  />
                  <Line 
                    type="monotone" 
                    dataKey="count" 
                    stroke="#3b82f6" 
                    strokeWidth={3} 
                    dot={{ r: 4, fill: '#3b82f6' }} 
                  />
                </LineChart>
              </ResponsiveContainer>
              <p className="text-center text-[9px] font-bold text-slate-400 uppercase mt-2">Weekly Staff Turnout</p>
            </div>
            <div className="space-y-3">
              <h4 className="text-[10px] font-black text-slate-400 uppercase tracking-widest">Active Services</h4>
              <div className="space-y-4">
                {[
                  { name: "Carpentry", count: 42, color: "bg-blue-500", w: "w-[85%]" },
                  { name: "Electrical Repair", count: 29, color: "bg-green-500", w: "w-[60%]" },
                  { name: "Plumbing", count: 18, color: "bg-orange-500", w: "w-[40%]" },
                ].map(skill => (
                  <div key={skill.name} className="space-y-1">
                    <div className="flex items-center justify-between text-[10px] font-bold">
                      <span className="text-slate-600">{skill.name}</span>
                      <span className="font-mono text-slate-400">{skill.count}</span>
                    </div>
                    <div className="w-full bg-slate-100 h-1 rounded-full overflow-hidden">
                      <div className={`${skill.color} h-full ${skill.w}`}></div>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Reports & AI */}
      <div className="grid grid-cols-12 gap-4">
        <div className="col-span-12 lg:col-span-8 bg-white rounded-xl border border-slate-200 overflow-hidden">
          <div className="p-3 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h3 className="text-[10px] font-black uppercase text-slate-600 tracking-wider">Recent Reports & Blotter</h3>
            <button className="text-[9px] text-blue-600 font-black hover:underline">EXPORT LOGS</button>
          </div>
          <div className="p-0 overflow-auto">
            <table className="w-full text-left">
              <thead className="bg-slate-50/50 border-b border-slate-100">
                <tr className="text-[9px] uppercase text-slate-400 font-black">
                  <th className="px-4 py-2">Case ID</th>
                  <th className="px-4 py-2">Subject</th>
                  <th className="px-4 py-2 text-right">Status</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-100">
                {[
                  { id: "#2023-0492", title: "Noise Complaint (P4)", owner: "R. Santos", status: "MEDIATION", color: "bg-orange-100 text-orange-700" },
                  { id: "#2023-0491", title: "Boundary Dispute", owner: "Zone 2", status: "ONGOING", color: "bg-blue-100 text-blue-700" },
                  { id: "#2023-0488", title: "Lost Document Inquiry", owner: "Mary Reyes", status: "RESOLVED", color: "bg-green-100 text-green-700" },
                  { id: "#2023-0485", title: "Trash Disposal Issue", owner: "Public Rd", status: "URGENT", color: "bg-red-100 text-red-700" },
                ].map(row => (
                  <tr key={row.id} className="hover:bg-slate-50 transition-colors">
                    <td className="px-4 py-2 text-[10px] font-mono font-bold text-slate-500">{row.id}</td>
                    <td className="px-4 py-2">
                      <p className="text-[11px] font-bold text-slate-800">{row.title}</p>
                      <p className="text-[9px] text-slate-400 font-medium uppercase">{row.owner}</p>
                    </td>
                    <td className="px-4 py-2 text-right">
                      <span className={`px-1.5 py-0.5 rounded text-[9px] font-black ${row.color}`}>{row.status}</span>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>

        <div className="col-span-12 lg:col-span-4 bg-slate-900 rounded-xl border border-slate-800 p-4 flex flex-col gap-3">
          <div className="flex items-center gap-2">
            <div className="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center text-xs">🤖</div>
            <h3 className="text-[10px] font-black text-white uppercase tracking-widest">AI Logistic Assistant</h3>
          </div>
          <div className="flex-1 bg-slate-800/40 rounded-lg p-3 overflow-y-auto space-y-3 min-h-[200px]">
             {chatMessages.map((msg, idx) => (
                <div key={idx} className={`flex gap-2 ${msg.role === 'user' ? 'justify-end' : ''}`}>
                   {msg.role === 'ai' && <div className="shrink-0 w-5 h-5 bg-blue-600 rounded-full flex items-center justify-center text-[9px] text-white">AI</div>}
                   <p className={`p-2 rounded text-[10px] leading-relaxed border ${
                     msg.role === 'ai' 
                       ? 'bg-slate-800 text-slate-300 rounded-r-lg rounded-bl-lg border-slate-700/50' 
                       : 'bg-blue-600 text-white rounded-l-lg rounded-br-lg border-blue-500/50 font-medium italic'
                   }`}>
                     {msg.text}
                   </p>
                </div>
             ))}
             {isAiProcessing && (
               <div className="flex gap-2">
                 <div className="shrink-0 w-5 h-5 bg-blue-600 rounded-full flex items-center justify-center text-[9px] text-white animate-pulse">AI</div>
                 <div className="bg-slate-800 text-slate-500 p-2 rounded-r-lg rounded-bl-lg text-[9px] border border-slate-700/50">Processing...</div>
               </div>
             )}
          </div>
          <div className="flex gap-2">
            <input 
              type="text" 
              value={chatInput}
              onChange={(e) => setChatInput(e.target.value)}
              onKeyPress={(e) => e.key === 'Enter' && handleAiChat()}
              placeholder="Send instruction..." 
              className="flex-1 bg-slate-800 border border-slate-700 text-white text-[10px] px-3 py-1.5 rounded focus:ring-1 focus:ring-blue-500 outline-none" 
            />
            <button 
              onClick={handleAiChat}
              disabled={isAiProcessing}
              className="bg-blue-600 text-white px-3 py-1.5 rounded text-[10px] font-black uppercase disabled:opacity-50"
            >
              {isAiProcessing ? "..." : "Send"}
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}
