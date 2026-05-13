import React, { useState, useRef, useEffect } from "react";
import { 
  MessageSquare, 
  X, 
  Send, 
  Bot, 
  User, 
  Minus,
  Sparkles,
  ChevronRight
} from "lucide-react";
import { motion, AnimatePresence } from "motion/react";
import { useAuth } from "../hooks/useAuth";

export default function Chatbot() {
  const { user } = useAuth();
  const [isOpen, setIsOpen] = useState(false);
  const [messages, setMessages] = useState<any[]>([]);
  const [input, setInput] = useState("");
  const [isTyping, setIsTyping] = useState(false);
  const [isMinimized, setIsMinimized] = useState(false);
  const scrollRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    if (messages.length === 0) {
      setMessages([{
        id: '1',
        text: `Hello ${user?.name || 'Resident'}! I'm PanipBot. How can I help you today? I can assist with document requirements, local services, or filing reports.`,
        sender: 'bot',
        timestamp: new Date()
      }]);
    }
  }, [user]);

  useEffect(() => {
    if (scrollRef.current) {
      scrollRef.current.scrollTop = scrollRef.current.scrollHeight;
    }
  }, [messages]);

  const handleSend = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!input.trim() || isTyping) return;

    const userMsg = {
      id: Date.now().toString(),
      text: input,
      sender: 'user',
      timestamp: new Date()
    };

    setMessages(prev => [...prev, userMsg]);
    setInput("");
    setIsTyping(true);

    try {
      const res = await fetch("/api/ai/chat", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ 
          message: input, 
          context: user?.role === 'admin' || user?.role === 'captain' || user?.role === 'secretary' ? "official" : "resident" 
        }),
      });
      const data = await res.json();
      
      setMessages(prev => [...prev, {
        id: (Date.now() + 1).toString(),
        text: data.text,
        sender: 'bot',
        timestamp: new Date()
      }]);
    } catch (err) {
      setMessages(prev => [...prev, {
        id: (Date.now() + 1).toString(),
        text: "I'm having a bit of trouble connecting to the Barangay mainframe. Please try again in a moment.",
        sender: 'bot',
        timestamp: new Date()
      }]);
    } finally {
      setIsTyping(false);
    }
  };

  return (
    <div className="fixed bottom-6 right-6 z-[100] flex flex-col items-end">
      <AnimatePresence>
        {isOpen && (
          <motion.div
            initial={{ opacity: 0, y: 20, scale: 0.9 }}
            animate={{ opacity: 1, y: 0, scale: 1 }}
            exit={{ opacity: 0, y: 20, scale: 0.9 }}
            className={`bg-white rounded-[2rem] shadow-2xl border border-slate-200 flex flex-col overflow-hidden mb-4 ${
              isMinimized ? 'h-16 w-80' : 'h-[600px] w-[400px]'
            }`}
          >
            {/* Header */}
            <div className="bg-slate-900 p-5 flex items-center justify-between shrink-0">
              <div className="flex items-center gap-3">
                <div className="w-10 h-10 bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-lg overflow-hidden relative">
                   <Sparkles className="w-6 h-6 z-10" />
                   <div className="absolute inset-0 bg-gradient-to-br from-blue-400 to-transparent opacity-50"></div>
                </div>
                <div>
                   <h3 className="text-white font-black tracking-tight leading-none mb-1">PanipBot AI</h3>
                   <div className="flex items-center gap-1.5">
                      <div className="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></div>
                      <span className="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none">
                        {isTyping ? "Synthesizing Response..." : "Intelligent Assistant"}
                      </span>
                   </div>
                </div>
              </div>
              <div className="flex items-center gap-2">
                <button 
                  onClick={() => setIsMinimized(!isMinimized)}
                  className="p-2 text-slate-400 hover:text-white hover:bg-white/10 rounded-xl transition-all"
                >
                  <Minus className="w-5 h-5" />
                </button>
                <button 
                  onClick={() => setIsOpen(false)}
                  className="p-2 text-slate-400 hover:text-white hover:bg-white/10 rounded-xl transition-all"
                >
                  <X className="w-5 h-5" />
                </button>
              </div>
            </div>

            {/* Content */}
            {!isMinimized && (
              <>
                <div 
                  ref={scrollRef}
                  className="flex-1 bg-slate-50 p-6 space-y-6 overflow-y-auto"
                >
                  {messages.map((msg) => (
                    <div 
                      key={msg.id} 
                      className={`flex ${msg.sender === 'user' ? 'justify-end' : 'justify-start'}`}
                    >
                      <div className={`max-w-[85%] space-y-1 ${msg.sender === 'user' ? 'items-end' : 'items-start'} flex flex-col`}>
                        <div className={`p-4 rounded-3xl font-medium text-sm leading-relaxed shadow-sm ${
                          msg.sender === 'user' 
                            ? 'bg-blue-600 text-white rounded-tr-none' 
                            : 'bg-white text-slate-800 border border-slate-200 rounded-tl-none'
                        }`}>
                          {msg.text}
                        </div>
                        <span className="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-2">
                          {msg.sender === 'bot' ? 'Assistant' : 'You'} • {new Date(msg.timestamp).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
                        </span>
                      </div>
                    </div>
                  ))}
                  {isTyping && (
                    <div className="flex justify-start">
                       <div className="bg-white border border-slate-200 p-4 rounded-3xl rounded-tl-none flex items-center gap-2">
                          <div className="w-1.5 h-1.5 bg-blue-400 rounded-full animate-bounce"></div>
                          <div className="w-1.5 h-1.5 bg-blue-400 rounded-full animate-bounce delay-100"></div>
                          <div className="w-1.5 h-1.5 bg-blue-400 rounded-full animate-bounce delay-200"></div>
                       </div>
                    </div>
                  )}
                </div>

                {/* Footer Input */}
                <form 
                  onSubmit={handleSend}
                  className="p-5 border-t border-slate-100 bg-white"
                >
                  <div className="flex items-center gap-3 bg-slate-100 p-2 pl-5 rounded-2xl border border-slate-200 focus-within:border-blue-500/50 focus-within:ring-4 focus-within:ring-blue-500/10 transition-all">
                    <input 
                      type="text"
                      value={input}
                      onChange={(e) => setInput(e.target.value)}
                      placeholder="Ask me anything..."
                      className="flex-1 bg-transparent py-2.5 outline-none text-sm font-bold text-slate-800 placeholder:text-slate-400"
                    />
                    <button 
                      type="submit"
                      disabled={!input.trim() || isTyping}
                      className="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg hover:bg-blue-500 transition-all disabled:opacity-50 active:scale-90"
                    >
                      <Send className="w-5 h-5" />
                    </button>
                  </div>
                  <div className="mt-4 flex items-center justify-center gap-4">
                     <span className="text-[10px] font-black text-slate-400 uppercase tracking-widest">Suggestions:</span>
                     {["Requirements", "Emergency", "Market"].map(s => (
                       <button 
                         key={s}
                         onClick={() => setInput(s)}
                         className="text-[10px] font-black text-blue-600 hover:underline uppercase tracking-widest"
                       >
                         {s}
                       </button>
                     ))}
                  </div>
                </form>
              </>
            )}
          </motion.div>
        )}
      </AnimatePresence>

      <motion.button
        whileHover={{ scale: 1.05 }}
        whileTap={{ scale: 0.95 }}
        onClick={() => setIsOpen(!isOpen)}
        className="w-16 h-16 bg-blue-600 rounded-3xl flex items-center justify-center text-white shadow-2xl shadow-blue-600/40 relative group overflow-hidden border-b-4 border-blue-800"
      >
        <div className="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
        {isOpen ? <X className="w-8 h-8 z-10" /> : <MessageSquare className="w-8 h-8 z-10" />}
        {!isOpen && (
          <span className="absolute -top-1 -right-1 w-5 h-5 bg-red-500 rounded-full border-4 border-white animate-bounce"></span>
        )}
      </motion.button>
    </div>
  );
}
