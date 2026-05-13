import { useState, useEffect } from "react";
import { 
  Search, 
  UserPlus, 
  Filter, 
  MoreVertical, 
  Download,
  Mail,
  Phone,
  Calendar,
  MapPin,
  Tag,
  Users
} from "lucide-react";
import { motion, AnimatePresence } from "motion/react";

export default function Residents() {
  const [residents, setResidents] = useState<any[]>([]);
  const [searchTerm, setSearchTerm] = useState("");
  const [isModalOpen, setIsModalOpen] = useState(false);

  useEffect(() => {
    fetch("/api/residents", {
      headers: {
        "Authorization": `Bearer ${localStorage.getItem('token')}`
      }
    })
      .then(res => res.json())
      .then(data => {
        if (data.length === 0) {
          // Sample data if empty
          setResidents([
            { id: "RES-2024-001", first_name: "John", last_name: "Doe", birth_date: "1990-05-15", address: "St. 4, Panipuan", contact: "09123456789", gender: "Male", tags: ["Voter", "Solo Parent"] },
            { id: "RES-2024-002", first_name: "Maria", last_name: "Santos", birth_date: "1985-11-22", address: "Main Rd, Panipuan", contact: "09123333333", gender: "Female", tags: ["Voter", "Senior"] },
            { id: "RES-2024-003", first_name: "Leo", last_name: "Dizon", birth_date: "2005-02-10", address: "Calle Uno, Panipuan", contact: "09123444444", gender: "Male", tags: [] },
          ]);
        } else {
          setResidents(data);
        }
      });
  }, []);

  const filteredResidents = residents.filter(r => 
    `${r.first_name} ${r.last_name}`.toLowerCase().includes(searchTerm.toLowerCase()) ||
    r.id.toLowerCase().includes(searchTerm.toLowerCase())
  );

  return (
    <div className="space-y-4">
      {/* Header Actions */}
      <div className="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-3 rounded-lg border border-slate-200 shadow-sm">
        <div className="relative flex-1 max-w-sm group">
          <Search className="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400 group-focus-within:text-blue-500 transition-colors" />
          <input
            type="text"
            placeholder="Search name, ID..."
            value={searchTerm}
            onChange={(e) => setSearchTerm(e.target.value)}
            className="w-full pl-9 pr-4 py-1.5 bg-slate-50 border border-slate-200 rounded text-[11px] outline-none focus:ring-1 focus:ring-blue-500 transition-all font-medium"
          />
        </div>
        
        <div className="flex items-center gap-2">
          <button className="flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 text-slate-700 rounded text-[10px] font-black uppercase tracking-wider hover:bg-slate-200 transition-all border border-slate-200">
            <Filter className="w-3 h-3" />
            <span>Filter</span>
          </button>
          <button className="flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 text-slate-700 rounded text-[10px] font-black uppercase tracking-wider hover:bg-slate-200 transition-all border border-slate-200">
            <Download className="w-3 h-3" />
            <span>Export</span>
          </button>
          <button 
            onClick={() => setIsModalOpen(true)}
            className="flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 text-white rounded text-[10px] font-black uppercase tracking-wider hover:bg-blue-500 shadow-sm transition-all shadow-blue-200"
          >
            <UserPlus className="w-3 h-3" />
            <span>Add Resident</span>
          </button>
        </div>
      </div>

      {/* Table Layout */}
      <div className="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-left">
            <thead className="bg-slate-50 border-b border-slate-200">
              <tr className="text-[10px] uppercase text-slate-400 font-black tracking-widest">
                <th className="px-4 py-2.5">ID / Name</th>
                <th className="px-4 py-2.5">Contact & Address</th>
                <th className="px-4 py-2.5">Status / Tags</th>
                <th className="px-4 py-2.5 text-right">Actions</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {filteredResidents.map((resident) => (
                <tr key={resident.id} className="hover:bg-slate-50 transition-colors group">
                  <td className="px-4 py-3">
                    <div className="flex items-center gap-3">
                      <div className="w-8 h-8 rounded bg-blue-50 text-blue-600 flex items-center justify-center font-black text-[11px] shrink-0">
                        {resident.first_name.charAt(0)}{resident.last_name.charAt(0)}
                      </div>
                      <div>
                        <p className="text-[12px] font-bold text-slate-800 tracking-tight leading-none">
                          {resident.first_name} {resident.last_name}
                        </p>
                        <p className="text-[9px] font-mono font-bold text-slate-400 mt-1 uppercase">{resident.id}</p>
                      </div>
                    </div>
                  </td>
                  <td className="px-4 py-3">
                    <div className="space-y-1">
                      <div className="flex items-center gap-2 text-slate-600">
                        <Phone className="w-3 h-3 opacity-50" />
                        <span className="text-[10px] font-bold">{resident.contact || 'N/A'}</span>
                      </div>
                      <div className="flex items-center gap-2 text-slate-400">
                        <MapPin className="w-3 h-3 opacity-50" />
                        <span className="text-[10px] font-medium">{resident.address}</span>
                      </div>
                    </div>
                  </td>
                  <td className="px-4 py-3">
                    <div className="flex flex-wrap gap-1.5">
                      {resident.tags?.map((tag: any) => (
                        <span key={tag} className="px-2 py-0.5 bg-blue-50 text-blue-600 text-[9px] font-black uppercase rounded border border-blue-100">
                          {tag}
                        </span>
                      ))}
                      {(!resident.tags || resident.tags.length === 0) && (
                        <span className="px-2 py-0.5 bg-slate-50 text-slate-400 text-[9px] font-black uppercase rounded border border-slate-100">
                          REGULAR
                        </span>
                      )}
                    </div>
                  </td>
                  <td className="px-4 py-3 text-right">
                    <div className="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                      <button className="px-2 py-1 text-[9px] font-black text-slate-500 hover:text-blue-600 hover:bg-blue-50 rounded">VIEW</button>
                      <button className="px-2 py-1 text-[9px] font-black text-slate-500 hover:text-blue-600 hover:bg-blue-50 rounded">EDIT</button>
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>

      {/* Empty State */}
      {filteredResidents.length === 0 && (
        <div className="text-center py-20 bg-white rounded-3xl border-2 border-dashed border-slate-200">
          <div className="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
             <Users className="w-10 h-10 text-slate-300" />
          </div>
          <h3 className="text-xl font-bold text-slate-900">No residents found</h3>
          <p className="text-slate-500 font-medium">Try adjusting your search or add a new resident.</p>
        </div>
      )}
    </div>
  );
}
