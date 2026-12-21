import { cpSync, existsSync, mkdirSync, readdirSync, readFileSync, rmSync, statSync, writeFileSync } from "node:fs";
import path from "node:path";

const projectRoot = process.cwd();
const outDir = path.join(projectRoot, "out");
const deployDir = path.join(projectRoot, "siteground");
const apacheConfigPath = path.join(projectRoot, "public", ".htaccess");

if (!existsSync(outDir)) {
  console.error("Missing out/ directory. Run `npm run build` first.");
  process.exit(1);
}

rmSync(deployDir, { recursive: true, force: true });
mkdirSync(deployDir, { recursive: true });
cpSync(outDir, deployDir, { recursive: true });

if (existsSync(apacheConfigPath)) {
  cpSync(apacheConfigPath, path.join(deployDir, ".htaccess"));
}

const htmlFiles = collectFiles(deployDir, (filePath) => filePath.endsWith(".html"));
const missingAssets = new Set();

for (const htmlFile of htmlFiles) {
  const html = readFileSync(htmlFile, "utf8");
  const matches = html.matchAll(/(?:href|src)="(\/[^"#?]+)"/g);

  for (const match of matches) {
    const assetPath = match[1];

    if (
      assetPath.startsWith("/_next/") ||
      assetPath.startsWith("/images/") ||
      assetPath.startsWith("/logo/")
    ) {
      const localPath = path.join(deployDir, assetPath.slice(1));
      if (!existsSync(localPath)) {
        missingAssets.add(`${path.relative(projectRoot, htmlFile)} -> ${assetPath}`);
      }
    }
  }
}

const summaryPath = path.join(deployDir, "DEPLOY-README.txt");
writeFileSync(
  summaryPath,
  [
    "Upload the contents of this folder to SiteGround public_html for podcast.occamsadvisory.com.",
    "Do not upload the project root, .next/, or a mix of old and new files.",
    "Before uploading, delete the old public_html contents for this subdomain or replace them in one sync step.",
    "",
    "This folder is copied from out/ and validated so each exported HTML file points to files that exist here.",
  ].join("\n"),
);

if (missingAssets.size > 0) {
  console.error("Export validation failed. Missing assets referenced by HTML:");
  for (const entry of [...missingAssets].sort()) {
    console.error(`- ${entry}`);
  }
  process.exit(1);
}

console.log("Prepared siteground/ deploy bundle.");
console.log("Upload only the contents of siteground/ to SiteGround public_html.");

function collectFiles(dir, predicate) {
  const entries = readdirSync(dir);
  const files = [];

  for (const entry of entries) {
    const fullPath = path.join(dir, entry);
    const stats = statSync(fullPath);

    if (stats.isDirectory()) {
      files.push(...collectFiles(fullPath, predicate));
      continue;
    }

    if (predicate(fullPath)) {
      files.push(fullPath);
    }
  }

  return files;
}
