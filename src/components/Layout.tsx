import { Outlet, Link, useLocation } from "react-router-dom";
import { useAuth } from "../hooks/useAuth";
import { 
  Home, 
  Users, 
  ShoppingBag, 
  Clock, 
  FileText, 
  AlertTriangle, 
  LogOut,
  Menu,
  X,
  Bell,
  MessageSquare
} from "lucide-react";
import { useState } from "react";
import { motion, AnimatePresence } from "motion/react";
import Chatbot from "./Chatbot";

export default function Layout() {
  const { user, logout } = useAuth();
  const location = useLocation();
  const [isSidebarOpen, setIsSidebarOpen] = useState(true);

  const menuItems = [
    { name: "Dashboard", path: "/dashboard", icon: Home, roles: ["admin", "captain", "secretary", "tanod", "kagawad", "resident"] },
    { name: "Residents", path: "/residents", icon: Users, roles: ["admin", "captain", "secretary"] },
    { name: "Marketplace", path: "/marketplace", icon: ShoppingBag, roles: ["admin", "captain", "secretary", "resident", "user"] },
    { name: "Attendance", path: "/attendance", icon: Clock, roles: ["admin", "captain", "tanod"] },
    { name: "Documents", path: "/documents", icon: FileText, roles: ["admin", "captain", "secretary", "resident"] },
    { name: "Blotter", path: "/blotter", icon: AlertTriangle, roles: ["admin", "captain", "secretary", "tanod"] },
  ];

  const filteredMenu = menuItems.filter(item => item.roles.includes(user.role));

  return (
    <div className="flex h-screen bg-slate-100 font-sans">
      {/* Sidebar */}
      <AnimatePresence mode="wait">
        {isSidebarOpen && (
          <motion.aside
            initial={{ x: -240 }}
            animate={{ x: 0 }}
            exit={{ x: -240 }}
            className="w-56 bg-slate-900 text-slate-300 flex flex-col shrink-0 z-50 sticky top-0 h-screen"
          >
            <div className="p-4 border-b border-slate-800 flex items-center gap-3">
              <div className="w-8 h-8 bg-blue-600 rounded flex items-center justify-center font-bold text-white shrink-0">P1</div>
              <div>
                <h1 className="text-white font-bold leading-none tracking-tight">PanipOne</h1>
                <p className="text-[10px] text-slate-500 uppercase tracking-widest mt-1">Brgy. Panipuan</p>
              </div>
              <button onClick={() => setIsSidebarOpen(false)} className="lg:hidden ml-auto">
                <X className="w-4 h-4" />
              </button>
            </div>
            
            <nav className="flex-1 p-2 space-y-1 mt-2 overflow-y-auto scrollbar-hide">
              <div className="px-3 py-2 text-[10px] font-bold text-slate-500 uppercase tracking-wider">Navigation</div>
              {filteredMenu.map((item) => {
                const isActive = location.pathname === item.path;
                return (
                  <Link
                    key={item.path}
                    to={item.path}
                    className={`flex items-center space-x-3 px-3 py-2 rounded-md transition-all duration-200 group ${
                      isActive 
                        ? "bg-blue-600/20 text-white" 
                        : "text-slate-400 hover:bg-white/5 hover:text-white"
                    }`}
                  >
                    <item.icon className={`w-4 h-4 ${isActive ? "text-blue-400" : "group-hover:text-blue-400"}`} />
                    <span className="text-sm font-medium">{item.name}</span>
                  </Link>
                );
              })}
            </nav>

            <div className="p-4 border-t border-slate-800 bg-slate-900/50">
              <div className="flex items-center space-x-3 mb-4">
                <div className="w-8 h-8 rounded bg-blue-100 flex items-center justify-center font-bold text-blue-700 text-xs shrink-0">
                  {user.name.charAt(0)}
                </div>
                <div className="overflow-hidden leading-none">
                  <p className="text-xs font-bold text-white truncate">{user.name}</p>
                  <p className="text-[10px] text-slate-500 uppercase mt-1">{user.role}</p>
                </div>
              </div>
              <div className="flex items-center gap-2 mb-3 text-[10px]">
                <span className="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                <span className="text-slate-500 font-bold uppercase tracking-widest">System: Online</span>
              </div>
              <button 
                onClick={logout}
                className="w-full flex items-center space-x-2 px-2 py-1.5 text-slate-500 hover:text-red-400 text-xs font-bold transition-colors"
              >
                <LogOut className="w-3.5 h-3.5" />
                <span>Sign Out</span>
              </button>
            </div>
          </motion.aside>
        )}
      </AnimatePresence>

      {/* Main Content */}
      <main className="flex-1 flex flex-col overflow-hidden min-w-0">
        <header className="h-14 bg-white border-b border-slate-200 px-6 flex items-center justify-between shadow-sm z-40 shrink-0">
          <div className="flex items-center space-x-4">
            {!isSidebarOpen && (
              <button 
                onClick={() => setIsSidebarOpen(true)}
                className="p-1.5 hover:bg-slate-100 rounded-lg transition-colors border border-slate-200"
              >
                <Menu className="w-4 h-4 text-slate-600" />
              </button>
            )}
            <h1 className="text-sm font-bold text-slate-800 uppercase tracking-tight">
              {menuItems.find(item => item.path === location.pathname)?.name || "Dashboard"}
            </h1>
            <span className="text-[10px] bg-slate-50 text-slate-500 px-2 py-0.5 rounded border border-slate-200 font-mono hidden sm:block">
              {new Date().toLocaleDateString(undefined, { month: 'long', day: 'numeric', year: 'numeric' })} | {new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
            </span>
          </div>

          <div className="flex items-center space-x-2 sm:space-x-4">
            <button className="p-2 text-slate-400 hover:text-slate-600 transition-colors relative">
              <Bell className="w-4 h-4" />
              <span className="absolute top-1.5 right-1.5 w-1.5 h-1.5 bg-red-500 rounded-full border border-white"></span>
            </button>
            <button className="hidden sm:flex items-center space-x-2 bg-blue-50 text-blue-700 px-3 py-1.5 rounded text-[10px] font-black uppercase tracking-wider border border-blue-100 hover:bg-blue-100 transition-colors">
              <MessageSquare className="w-3.5 h-3.5" />
              <span>PanipBot AI</span>
            </button>
          </div>
        </header>

        <div className="flex-1 overflow-y-auto p-4 sm:p-5">
          <motion.div
            key={location.pathname}
            initial={{ opacity: 0, y: 10 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.3 }}
          >
            <Outlet />
          </motion.div>
        </div>
        <Chatbot />
      </main>
    </div>
  );
}
