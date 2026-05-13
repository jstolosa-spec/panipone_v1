import { useState } from "react";
import { 
  AlertTriangle, 
  Search, 
  Plus, 
  MapPin, 
  Calendar, 
  CheckCircle, 
  Clock, 
  ShieldAlert,
  ChevronRight,
  MoreVertical,
  Filter
} from "lucide-react";
import { motion } from "motion/react";

export default function Blotter() {
  const [reports, setReports] = useState([
    { id: "CASE-821", complainant: "Sarah Johnson", respondent: "Mike Wheeler", incident: "Noise Complaint", location: "St. 4, Panipuan", date: "2024-05-13", status: "Ongoing" },
    { id: "CASE-819", complainant: "Barangay Watch", respondent: "Unknown", incident: "Public Disturbance", location: "Plaza", date: "2024-05-12", status: "Resolved" },
    { id: "CASE-818", complainant: "Jane Doe", respondent: "David Smith", incident: "Theft", location: "Market Area", date: "2024-05-11", status: "Closed" },
  ]);

  return (
    <div className="space-y-8">
      {/* Header */}
      <div className="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
           <h2 className="text-3xl font-black text-slate-900 tracking-tight flex items-center gap-4">
              <div className="w-12 h-12 bg-red-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-red-600/30">
                <AlertTriangle className="w-6 h-6" />
              </div>
              Blotter & Incident Management
           </h2>
           <p className="text-slate-500 font-medium mt-2">Centralized monitoring for community peace and order.</p>
        </div>
        <button className="flex items-center gap-2 px-8 py-4 bg-red-600 text-white rounded-[1.5rem] font-black text-sm hover:bg-red-500 shadow-xl shadow-red-600/20 active:scale-95 transition-all">
          <Plus className="w-5 h-5" />
          <span>New Incident Report</span>
        </button>
      </div>

      {/* Stats Summary */}
      <div className="grid grid-cols-1 sm:grid-cols-3 gap-6">
         {[
           { label: "Active Cases", value: 3, icon: Clock, color: "text-amber-600", bg: "bg-amber-50" },
           { label: "Resolved (MTD)", value: 18, icon: CheckCircle, color: "text-emerald-600", bg: "bg-emerald-50" },
           { label: "Security Alerts", value: 0, icon: ShieldAlert, color: "text-blue-600", bg: "bg-blue-50" },
         ].map((stat, i) => (
           <div key={i} className={`p-6 rounded-[2rem] border transition-all ${stat.bg} ${stat.color} border-current/10 flex items-center justify-between`}>
              <div>
                 <p className="text-[10px] font-black uppercase tracking-widest opacity-70 mb-1">{stat.label}</p>
                 <p className="text-4xl font-black">{stat.value}</p>
              </div>
              <stat.icon className="w-10 h-10 opacity-20" />
           </div>
         ))}
      </div>

      {/* Main List */}
      <div className="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">
         <div className="p-8 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div className="relative flex-1 max-w-sm">
               <Search className="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
               <input type="text" placeholder="Search incidents..." className="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold outline-none focus:border-red-500 transition-colors" />
            </div>
            <button className="flex items-center gap-2 px-4 py-2 bg-slate-50 text-slate-600 rounded-xl text-xs font-black uppercase tracking-widest border border-slate-100 hover:bg-slate-100 transition-colors">
               <Filter className="w-4 h-4" />
               Filter Records
            </button>
         </div>

         <div className="divide-y divide-slate-100">
            {reports.map((report) => (
               <div key={report.id} className="p-8 hover:bg-slate-50/50 transition-colors group relative cursor-pointer">
                  <div className="flex flex-col lg:flex-row lg:items-center gap-8">
                     <div className="shrink-0 flex items-center gap-4">
                        <div className="text-[10px] font-black text-slate-300 w-16">
                           {report.id}
                        </div>
                        <div className={`w-12 h-12 rounded-2xl flex items-center justify-center font-black ${
                           report.status === 'Ongoing' ? 'bg-amber-100 text-amber-600' :
                           report.status === 'Resolved' ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-500'
                        }`}>
                           {report.incident.charAt(0)}
                        </div>
                     </div>

                     <div className="flex-1 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                           <h4 className="text-lg font-black text-slate-900 group-hover:text-red-600 transition-colors">{report.incident}</h4>
                           <p className="text-slate-500 font-medium text-sm flex items-center gap-2 mt-1">
                              <span className="text-slate-400">vs</span> {report.respondent}
                           </p>
                        </div>
                        <div className="space-y-1">
                           <div className="flex items-center gap-2 text-slate-500 font-bold text-xs uppercase tracking-tighter">
                              <UserIcon className="w-3 h-3" />
                              {report.complainant}
                           </div>
                           <div className="flex items-center gap-2 text-slate-400 font-medium text-xs">
                              <MapPin className="w-3 h-3" />
                              {report.location}
                           </div>
                        </div>
                        <div className="flex items-center justify-between md:justify-start gap-8">
                           <div className="flex items-center gap-2 text-slate-400 font-medium text-xs">
                              <Calendar className="w-3 h-3" />
                              {report.date}
                           </div>
                           <span className={`px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest ${
                              report.status === 'Ongoing' ? 'bg-amber-100 text-amber-600' :
                              report.status === 'Resolved' ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-500'
                           }`}>
                              {report.status}
                           </span>
                        </div>
                     </div>

                     <div className="flex items-center justify-end gap-4">
                        <button className="p-3 bg-slate-900 text-white rounded-2xl opacity-0 group-hover:opacity-100 transition-all hover:scale-110 active:scale-95 shadow-lg shadow-slate-900/20">
                           <ChevronRight className="w-5 h-5" />
                        </button>
                        <button className="text-slate-300 hover:text-slate-600 transition-colors">
                           <MoreVertical className="w-5 h-5" />
                        </button>
                     </div>
                  </div>
               </div>
            ))}
         </div>

         <div className="p-8 bg-slate-50/50 flex items-center justify-center border-t border-slate-100">
            <button className="text-blue-600 font-black text-xs uppercase tracking-[0.2em] hover:tracking-[0.3em] transition-all">Load More Archives</button>
         </div>
      </div>
    </div>
  );
}

function UserIcon(props: any) {
  return (
    <svg {...props} xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
      <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
      <circle cx="12" cy="7" r="4" />
    </svg>
  );
}
