const isProduction = process.env.NODE_ENV === "production";
const basePath = isProduction ? "/digital-marketing-service-agency" : "";

/** @type {import('next').NextConfig} */
const nextConfig = {
  reactCompiler: true,
  assetPrefix: basePath || undefined,
  basePath,
  trailingSlash: true,
  output: "export",
  env: {
    NEXT_PUBLIC_BASE_PATH: basePath,
  },
  images: {
    unoptimized: true,
  },
};

export default nextConfig;
