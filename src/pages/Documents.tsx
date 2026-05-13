import { useState } from "react";
import { 
  FileText, 
  Search, 
  Plus, 
  Printer, 
  CheckCircle, 
  Clock, 
  AlertCircle,
  FileBadge,
  ShieldCheck,
  MoreVertical,
  History
} from "lucide-react";
import { motion } from "motion/react";

export default function Documents() {
  const [requests, setRequests] = useState([
    { id: "DOC-001", resident: "John Doe", type: "Barangay Clearance", purpose: "Employment", date: "2024-05-12", status: "Ready" },
    { id: "DOC-002", resident: "Maria Santos", type: "Cert. of Residency", purpose: "Bank Requirement", date: "2024-05-13", status: "Processing" },
    { id: "DOC-003", resident: "Leo Dizon", type: "Cert. of Indigency", purpose: "Medical Aid", date: "2024-05-13", status: "Pending Approval" },
  ]);

  const docTypes = [
    { name: "Barangay Clearance", icon: ShieldCheck, color: "bg-blue-500" },
    { name: "Cert. of Residency", icon: FileBadge, color: "bg-purple-500" },
    { name: "Cert. of Indigency", icon: HeartHandshake, color: "bg-emerald-500" },
    { name: "Business Clearance", icon: Briefcase, color: "bg-amber-500" },
  ];

  return (
    <div className="space-y-8">
      {/* Quick Request Section */}
      <div className="bg-slate-900 rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl border-b-8 border-blue-600">
         <div className="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-8">
            <div>
               <h2 className="text-4xl font-black tracking-tight mb-2">Document Hub</h2>
               <p className="text-slate-400 font-medium max-w-sm">Automated processing and digital verification for all official Barangay documents.</p>
            </div>
            <div className="flex gap-4">
               <button className="bg-blue-600 hover:bg-blue-500 text-white px-8 py-4 rounded-2xl font-black flex items-center gap-3 transition-all active:scale-95 shadow-xl shadow-blue-600/20">
                  <Plus className="w-5 h-5" />
                  New Request
               </button>
               <button className="bg-white/10 hover:bg-white/20 text-white px-8 py-4 rounded-2xl font-black flex items-center gap-3 transition-all border border-white/10">
                  <History className="w-5 h-5" />
                  Track Status
               </button>
            </div>
         </div>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
         {/* Live Requests Table */}
         <div className="lg:col-span-2 bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">
            <div className="p-8 border-b border-slate-100 flex items-center justify-between">
               <h3 className="text-xl font-bold text-slate-900 tracking-tight">Recent Requests</h3>
               <div className="relative">
                  <Search className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                  <input type="text" placeholder="Search..." className="pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold outline-none focus:border-blue-500 transition-colors" />
               </div>
            </div>
            <div className="overflow-x-auto">
               <table className="w-full text-left">
                  <thead>
                     <tr className="bg-slate-50/50">
                        <th className="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">ID</th>
                        <th className="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Resident</th>
                        <th className="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Document</th>
                        <th className="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                        <th className="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Action</th>
                     </tr>
                  </thead>
                  <tbody className="divide-y divide-slate-100">
                     {requests.map((req) => (
                        <tr key={req.id} className="group hover:bg-slate-50/50 transition-colors">
                           <td className="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">{req.id}</td>
                           <td className="px-8 py-6 font-bold text-slate-900">{req.resident}</td>
                           <td className="px-8 py-6">
                              <div className="flex flex-col">
                                 <span className="text-sm font-bold text-slate-700">{req.type}</span>
                                 <span className="text-[10px] font-bold text-slate-400 italic">{req.purpose}</span>
                              </div>
                           </td>
                           <td className="px-8 py-6">
                              <span className={`px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest flex items-center gap-2 w-fit ${
                                 req.status === 'Ready' ? 'bg-emerald-100 text-emerald-600' :
                                 req.status === 'Processing' ? 'bg-blue-100 text-blue-600' : 'bg-amber-100 text-amber-600'
                              }`}>
                                 {req.status === 'Ready' ? <CheckCircle className="w-3 h-3" /> : <Clock className="w-3 h-3" />}
                                 {req.status}
                              </span>
                           </td>
                           <td className="px-8 py-6 text-right">
                              {req.status === 'Ready' ? (
                                 <button className="bg-slate-900 text-white p-2 rounded-xl hover:scale-110 active:scale-95 transition-all shadow-lg shadow-slate-900/20">
                                    <Printer className="w-4 h-4" />
                                 </button>
                              ) : (
                                 <button className="text-slate-400 hover:text-slate-900 transition-colors">
                                    <MoreVertical className="w-5 h-5" />
                                 </button>
                              )}
                           </td>
                        </tr>
                     ))}
                  </tbody>
               </table>
            </div>
         </div>

         {/* Stats and Helpers */}
         <div className="space-y-8">
            <div className="bg-white p-8 rounded-[2rem] border border-slate-200 shadow-sm">
               <h3 className="font-bold text-slate-900 text-xl tracking-tight mb-6">Service Statistics</h3>
               <div className="space-y-4">
                  {[
                     { label: "Approved (Daily)", value: "24", trend: "+12%", color: "text-emerald-600" },
                     { label: "Rejected (Daily)", value: "2", trend: "-5%", color: "text-red-500" },
                     { label: "Average Time", value: "15m", trend: "Fast", color: "text-blue-600" },
                  ].map((stat, i) => (
                     <div key={i} className="flex items-center justify-between p-4 bg-slate-50 rounded-2xl">
                        <span className="text-xs font-bold text-slate-500 uppercase tracking-widest">{stat.label}</span>
                        <div className="text-right">
                           <p className="font-black text-slate-900 text-lg leading-none">{stat.value}</p>
                           <span className={`text-[10px] font-bold ${stat.color}`}>{stat.trend}</span>
                        </div>
                     </div>
                  ))}
               </div>
            </div>

            <div className="bg-blue-50 border border-blue-100 p-8 rounded-[2rem]">
               <div className="w-12 h-12 bg-blue-600 text-white rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-blue-600/30">
                  <AlertCircle className="w-6 h-6" />
               </div>
               <h4 className="font-black text-blue-900 text-lg tracking-tight mb-2">Requirements Guide</h4>
               <p className="text-blue-700/80 text-sm font-medium leading-relaxed mb-6">Need to know what to bring for your document request? Ask our AI assistant below!</p>
               <button className="w-full py-4 bg-blue-600 text-white rounded-2xl font-black text-sm hover:bg-blue-500 transition-all shadow-xl shadow-blue-600/20">Ask Requirements</button>
            </div>
         </div>
      </div>
    </div>
  );
}

// Adding missing imports for custom icons
function HeartHandshake(props: any) {
  return (
    <svg {...props} xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
      <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
      <path d="M12 5 9.04 7.96a2.17 2.17 0 0 0 0 3.08c.82.82 2.13.82 2.96 0" />
      <path d="m12 5 2.96 2.96c.82.82.82 2.13 0 2.96-.82.82-2.13.82-2.96 0" />
      <path d="m7 13 2 2" />
      <path d="m17 13-2 2" />
    </svg>
  );
}

function Briefcase(props: any) {
  return (
    <svg {...props} xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
      <rect width="20" height="14" x="2" y="7" rx="2" ry="2" />
      <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
    </svg>
  );
}
