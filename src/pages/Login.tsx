import React, { useState } from "react";
import { useAuth } from "../hooks/useAuth";
import { useNavigate } from "react-router-dom";
import { motion } from "motion/react";
import { Shield, Lock, Mail, ArrowRight, Info } from "lucide-react";

export default function Login() {
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [error, setError] = useState("");
  const [isLoading, setIsLoading] = useState(false);
  const { login } = useAuth();
  const navigate = useNavigate();

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsLoading(true);
    setError("");

    try {
      const res = await fetch("/api/auth/login", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email, password }),
      });

      const data = await res.json();
      if (!res.ok) throw new Error(data.error);

      login(data.token, data.user);
      navigate("/dashboard");
    } catch (err: any) {
      setError(err.message);
    } finally {
      setIsLoading(false);
    }
  };

  return (
    <div className="min-h-screen bg-slate-900 flex items-center justify-center p-4 selection:bg-blue-500 selection:text-white font-sans">
      <div className="absolute inset-0 overflow-hidden">
        <div className="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-blue-600/10 rounded-full blur-[120px]"></div>
        <div className="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-slate-600/10 rounded-full blur-[120px]"></div>
      </div>

      <motion.div
        initial={{ opacity: 0, y: 10 }}
        animate={{ opacity: 1, y: 0 }}
        className="w-full max-w-sm relative z-10"
      >
        <div className="bg-slate-900 border border-slate-800 p-6 rounded-lg shadow-2xl iot-scan">
          <div className="text-center mb-8 border-b border-slate-800 pb-6">
            <div className="w-10 h-10 bg-blue-600 rounded flex items-center justify-center mx-auto mb-3 font-black text-white">
              P1
            </div>
            <h1 className="text-xl font-black text-white tracking-widest uppercase leading-none">PanipOne</h1>
            <p className="text-[10px] text-slate-500 font-black uppercase tracking-[0.2em] mt-2">Executive Portal v2.4</p>
          </div>

          <form onSubmit={handleSubmit} className="space-y-4">
            <div className="space-y-1.5">
              <label className="text-[10px] font-black text-slate-500 uppercase tracking-widest pl-0.5">Authorization ID</label>
              <div className="relative group">
                <Mail className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-600 group-focus-within:text-blue-500 transition-colors" />
                <input
                  type="email"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                  placeholder="admin@panipuan.gov"
                  className="w-full bg-slate-950 border border-slate-800 text-white pl-10 pr-4 py-2.5 rounded text-xs outline-none focus:border-blue-600 transition-all placeholder:text-slate-700 font-mono"
                  required
                />
              </div>
            </div>

            <div className="space-y-1.5">
              <label className="text-[10px] font-black text-slate-500 uppercase tracking-widest pl-0.5">Security Key</label>
              <div className="relative group">
                <Lock className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-600 group-focus-within:text-blue-500 transition-colors" />
                <input
                  type="password"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  placeholder="••••••••"
                  className="w-full bg-slate-950 border border-slate-800 text-white pl-10 pr-4 py-2.5 rounded text-xs outline-none focus:border-blue-600 transition-all placeholder:text-slate-700 font-mono"
                  required
                />
              </div>
            </div>

            {error && (
              <div className="bg-red-500/10 border border-red-500/20 text-red-500 p-2.5 rounded text-[10px] font-black uppercase tracking-wider flex items-center gap-2">
                <div className="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse shrink-0"></div>
                {error}
              </div>
            )}

            <button
              type="submit"
              disabled={isLoading}
              className="w-full bg-blue-600 hover:bg-blue-500 text-white py-2.5 rounded text-xs font-black uppercase tracking-widest transition-all flex items-center justify-center gap-2 disabled:opacity-50"
            >
              {isLoading ? (
                <div className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
              ) : (
                <>
                  <span>Initialize System</span>
                  <ArrowRight className="w-3.5 h-3.5" />
                </>
              )}
            </button>
          </form>

          <div className="mt-6 pt-4 border-t border-slate-800">
            <div className="flex items-start gap-2 text-slate-600 mb-4">
              <Info className="w-3 h-3 shrink-0 mt-0.5" />
              <p className="text-[10px] font-bold leading-relaxed uppercase tracking-tighter">
                Restricted Area. Authorized Brgy. Panipuan Officials Only.
              </p>
            </div>
            
            <div className="bg-slate-950/50 rounded border border-slate-800 p-2.5">
              <p className="text-[9px] font-black text-blue-500 uppercase tracking-widest mb-2">Internal Test Accounts</p>
              <div className="grid grid-cols-2 gap-x-4 gap-y-2">
                {[
                  { role: "Captain", email: "captain@panipuan.gov" },
                  { role: "Secretary", email: "secretary@panipuan.gov" },
                  { role: "Kagawad", email: "kagawad@panipuan.gov" },
                  { role: "Tanod", email: "tanod@panipuan.gov" },
                  { role: "Resident", email: "resident@panipone.ph" },
                  { role: "Admin", email: "admin@panipuan.gov" },
                ].map(acc => (
                  <div key={acc.email} className="flex flex-col">
                    <span className="text-[8px] font-black text-slate-500 uppercase">{acc.role}</span>
                    <span className="text-[9px] font-mono text-slate-400 truncate">{acc.email}</span>
                  </div>
                ))}
              </div>
              <p className="text-[8px] text-slate-600 font-bold mt-2 pt-2 border-t border-slate-800 uppercase italic">
                Note: Passwords are role + "123" (e.g. captain123, resident123)
              </p>
            </div>
          </div>
        </div>
      </motion.div>
    </div>
  );
}
