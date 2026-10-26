import fs from "node:fs/promises";
import { FileBlob, SpreadsheetFile } from "@oai/artifact-tool";

const sourcePath = "/Users/gagan/Downloads/21 September - 20 Oktober 2026 template slip gaji aplikasi.xlsx";
const previousPath = "/Users/gagan/Downloads/payroll-data (3) - Copy.xlsx";
const outputPath = "/Users/gagan/Sites/payroll-system/outputs/email-enriched-payroll/21 September - 20 Oktober 2026 payroll dengan email.xlsx";

const normalizeName = (value) => String(value ?? "")
  .trim()
  .replace(/\s+/g, " ")
  .toLocaleLowerCase("id-ID");

const isEmail = (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(value ?? "").trim());

const source = await SpreadsheetFile.importXlsx(await FileBlob.load(sourcePath));
const previous = await SpreadsheetFile.importXlsx(await FileBlob.load(previousPath));
const targetSheet = source.worksheets.getItemAt(0);
const previousSheet = previous.worksheets.getItemAt(0);

const previousNames = previousSheet.getRange("C2:C604").values;
const previousEmails = previousSheet.getRange("D2:D604").values;
const targetNames = targetSheet.getRange("C2:C577").values;

const emailsByName = new Map();
for (let index = 0; index < previousNames.length; index += 1) {
  const key = normalizeName(previousNames[index][0]);
  const email = String(previousEmails[index][0] ?? "").trim().toLowerCase();
  if (!key || !isEmail(email)) continue;
  const values = emailsByName.get(key) ?? new Set();
  values.add(email);
  emailsByName.set(key, values);
}

const emailValues = [];
const matchedRows = [];
const manualRows = [];
for (let index = 0; index < targetNames.length; index += 1) {
  const rowNumber = index + 2;
  const name = String(targetNames[index][0] ?? "").trim();
  const candidates = [...(emailsByName.get(normalizeName(name)) ?? [])];
  if (name && candidates.length === 1) {
    emailValues.push([candidates[0]]);
    matchedRows.push(rowNumber);
  } else {
    emailValues.push([null]);
    if (name) manualRows.push(rowNumber);
  }
}

targetSheet.getRange("D2:D577").values = emailValues;
for (const row of matchedRows) {
  targetSheet.getRange(`D${row}`).format.fill = "#E2F0D9";
}
for (const row of manualRows) {
  targetSheet.getRange(`D${row}`).format.fill = "#FFF2CC";
}

await source.recalculate();
const targetEmailValues = targetSheet.getRange("D2:D577").values;
const filled = targetEmailValues.filter(([value]) => isEmail(value)).length;
const empty = targetEmailValues.filter(([value]) => !String(value ?? "").trim()).length;
if (filled !== 553 || empty !== 23) {
  throw new Error(`Validation failed: expected 553 filled and 23 blank emails, got ${filled} filled and ${empty} blank. Manual rows: ${manualRows.join(", ")}`);
}

await fs.mkdir(new URL(".", `file://${outputPath}`).pathname, { recursive: true });
const output = await SpreadsheetFile.exportXlsx(source);
await output.save(outputPath);

const saved = await SpreadsheetFile.importXlsx(await FileBlob.load(outputPath));
const savedSheet = saved.worksheets.getItemAt(0);
const savedEmails = savedSheet.getRange("D2:D577").values;
const savedFilled = savedEmails.filter(([value]) => isEmail(value)).length;
const savedEmpty = savedEmails.filter(([value]) => !String(value ?? "").trim()).length;
if (savedFilled !== 553 || savedEmpty !== 23) {
  throw new Error(`Saved workbook verification failed: ${savedFilled} filled and ${savedEmpty} blank emails.`);
}
const preview = await saved.render({ sheetName: savedSheet.name, range: "A1:F25", scale: 1.5, format: "png" });
await fs.writeFile("/Users/gagan/Sites/payroll-system/outputs/email-enriched-payroll/preview.png", new Uint8Array(await preview.arrayBuffer()));
console.log(JSON.stringify({ outputPath, filled: savedFilled, manualRows, preview: "/Users/gagan/Sites/payroll-system/outputs/email-enriched-payroll/preview.png" }, null, 2));
