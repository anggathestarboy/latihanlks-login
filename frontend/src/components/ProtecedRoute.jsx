import { useEffect, useState } from "react";
import { Navigate } from "react-router-dom";
import axios from "axios";

export default function ProtectedRoute({ children }) {
  const [loading, setLoading] = useState(true);
  const [isValid, setIsValid] = useState(false);
  const token = localStorage.getItem("token");
  
  
  const verifyToken = async () => {
      if (!token) {
        setLoading(false);
        setIsValid(false);
        return;
      }

        const res = await axios.get("http://localhost:8000/api/user", {
          headers: { Authorization: `Bearer ${token}` },
        });

        if (res.status === 200) {
          setIsValid(true);
          setLoading(false);
        } else {
          setIsValid(false);
          setLoading(false);
          localStorage.removeItem("token");
        }
      
    };

  useEffect(() => {
    

    verifyToken();
  }, [token]);
  
  
  

  if (loading) {
    return <p>Memeriksa sesi login...</p>;
  }

  if (!isValid) {
    return <Navigate to="/" replace />;
  }

  return children;
}
