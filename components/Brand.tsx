export function BrandMark({ className = "" }: { className?: string }) {
  return (
    <span className={`brand__mark ${className}`.trim()}>
      <svg viewBox="0 0 48 48" role="img" aria-label="Bali Purnama 99">
        <defs>
          <linearGradient id="bpMark" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stopColor="#12374b" />
            <stop offset="1" stopColor="#0b1f2e" />
          </linearGradient>
        </defs>
        <rect width="48" height="48" rx="14" fill="url(#bpMark)" />
        <circle cx="34" cy="14" r="5.5" fill="#d5a253" />
        <path d="M5 34.5 16.5 17l8.2 10.3 5.4-6.6L43 34.5Z" fill="#0e7c86" />
        <path
          d="M5 36c6.3-4.6 12.2-4.6 19 0s12.6 4.6 19 0v3.2c-6.4 4.4-12.4 4.4-19 0s-12.6-4.4-19 0Z"
          fill="#ffffff"
          opacity=".9"
        />
        <path
          d="M5 28.6c6.3-3.6 12.2-3.6 19 0"
          stroke="#ffffff"
          strokeWidth="1.4"
          fill="none"
          opacity=".45"
          strokeLinecap="round"
        />
      </svg>
    </span>
  );
}

export default function Brand({ tagline = "Travel & Express" }: { tagline?: string }) {
  return (
    <>
      <BrandMark />
      <span className="brand__text">
        <strong>
          Bali Purnama <em>99</em>
        </strong>
        <small>{tagline}</small>
      </span>
    </>
  );
}
