"use client";

import { usePathname } from "next/navigation";
import { useEffect } from "react";

export default function BodyClass() {
  const pathname = usePathname() || "/";
  useEffect(() => {
    const isAdmin = pathname.startsWith("/admin") && pathname !== "/admin/login";
    const isAuth = pathname === "/admin/login";
    document.body.classList.toggle("admin-body", isAdmin);
    document.body.classList.toggle("auth-body", isAuth);
    return () => {
      document.body.classList.remove("admin-body", "auth-body", "nav-open", "admin-nav-open");
    };
  }, [pathname]);
  return null;
}
