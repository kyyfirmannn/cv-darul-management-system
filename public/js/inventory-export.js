// The report is built in the browser. Only the rows visible at export time are included.
window.InventoryExport = (() => {
  const headers = ['Kode', 'Nama barang', 'Kategori', 'Gudang', 'Total', 'Bagus', 'Rusak',
    'Terkunci', 'Siap sewa', 'Tarif sewa', 'Satuan'];
  const timeZone = 'Asia/Jakarta';

  function categoryName(value) {
    return value.toLowerCase() === 'ac' ? 'AC' : value.charAt(0).toUpperCase() + value.slice(1);
  }

  function toRow(item) {
    return [
      item.invCard, item.name, categoryName(item.category), item.warehouse,
      Number(item.total), Number(item.bagus), Number(item.rusak), Number(item.terkunci),
      item.available, Number(item.harga), item.satuan,
    ];
  }

  function csvFile(rows) {
    function csvCell(value) {
      if (typeof value === 'number') return value;
      // Quoting alone does not stop Excel interpreting user-entered text as a formula.
      const safe = /^[\s\uFEFF]*[=+@-]/.test(value) ? "'" + value : value;
      return '"' + safe.replaceAll('"', '""') + '"';
    }

    const data = [headers, ...rows].map(row => row.map(csvCell).join(';')).join('\r\n');
    return new Blob(['\uFEFFsep=;\r\n', data, '\r\n'], { type: 'text/csv;charset=utf-8' });
  }

  // XLSX is a ZIP of UTF-8 XML parts. Store the parts without compression so
  // a small report can be downloaded locally without a library or server.
  function makeArchive(parts) {
    const encoder = new TextEncoder();
    const files = [], directory = [];
    let offset = 0, directorySize = 0;
    const crcTable = Uint32Array.from({ length: 256 }, (_, value) => {
      for (let bit = 0; bit < 8; bit++) value = (value >>> 1) ^ ((value & 1) ? 0xedb88320 : 0);
      return value;
    });

    for (const [name, xml] of Object.entries(parts)) {
      const path = encoder.encode(name);
      const data = encoder.encode(xml);
      let crc = 0xffffffff;
      for (const byte of data) crc = crcTable[(crc ^ byte) & 255] ^ (crc >>> 8);

      const local = new DataView(new ArrayBuffer(30));
      local.setUint32(0, 0x04034b50, true);
      local.setUint16(4, 20, true);
      local.setUint16(12, 33, true); // Minimum ZIP date, 1980-01-01
      local.setUint32(14, ~crc, true);
      local.setUint32(18, data.length, true);
      local.setUint32(22, data.length, true);
      local.setUint16(26, path.length, true);
      files.push(local, path, data);

      const entry = new DataView(new ArrayBuffer(46));
      entry.setUint32(0, 0x02014b50, true);
      entry.setUint16(4, 20, true);
      new Uint8Array(entry.buffer, 6, 26).set(new Uint8Array(local.buffer, 4));
      entry.setUint32(42, offset, true);
      directory.push(entry, path);
      directorySize += entry.byteLength + path.length;
      offset += local.byteLength + path.length + data.length;
    }

    const end = new DataView(new ArrayBuffer(22));
    end.setUint32(0, 0x06054b50, true);
    end.setUint16(8, directory.length / 2, true);
    end.setUint16(10, directory.length / 2, true);
    end.setUint32(12, directorySize, true);
    end.setUint32(16, offset, true);
    return new Blob([...files, ...directory, end], {
      type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    });
  }

  const mainNS = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
  const relNS = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
  const packageNS = 'http://schemas.openxmlformats.org/package/2006/relationships';

  function workbook(worksheet, styles, lastRow) {
    const type = 'application/vnd.openxmlformats-officedocument.spreadsheetml.';
    return makeArchive({
      '[Content_Types].xml': '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">' +
        '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>' +
        '<Default Extension="xml" ContentType="application/xml"/>' +
        '<Override PartName="/xl/workbook.xml" ContentType="' + type + 'sheet.main+xml"/>' +
        '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="' + type + 'worksheet+xml"/>' +
        '<Override PartName="/xl/styles.xml" ContentType="' + type + 'styles+xml"/></Types>',
      '_rels/.rels': '<Relationships xmlns="' + packageNS + '">' +
        '<Relationship Id="rId1" Type="' + relNS + '/officeDocument" Target="xl/workbook.xml"/></Relationships>',
      'xl/_rels/workbook.xml.rels': '<Relationships xmlns="' + packageNS + '">' +
        '<Relationship Id="rId1" Type="' + relNS + '/worksheet" Target="worksheets/sheet1.xml"/>' +
        '<Relationship Id="rId2" Type="' + relNS + '/styles" Target="styles.xml"/></Relationships>',
      'xl/workbook.xml': '<workbook xmlns="' + mainNS + '" xmlns:r="' + relNS + '">' +
        '<bookViews><workbookView/></bookViews><sheets><sheet name="Inventaris" sheetId="1" r:id="rId1"/></sheets>' +
        '<definedNames><definedName name="_xlnm.Print_Area" localSheetId="0">Inventaris!$A$1:$K$' + lastRow + '</definedName>' +
        '<definedName name="_xlnm.Print_Titles" localSheetId="0">Inventaris!$1:$8</definedName></definedNames>' +
        '<calcPr fullCalcOnLoad="1"/></workbook>',
      'xl/styles.xml': styles,
      'xl/worksheets/sheet1.xml': worksheet,
    });
  }

  // Reuse identical fonts, fills and cell formats across all rows.
  function reportStyles() {
    const fonts = [], formats = [];
    const fills = ['<fill><patternFill patternType="none"/></fill>', '<fill><patternFill patternType="gray125"/></fill>'];
    function register(list, xml) {
      const index = list.indexOf(xml);
      return index < 0 ? list.push(xml) - 1 : index;
    }

    function style(background, color, size = 10, bold = false, align = 'left', number = 0) {
      const font = register(fonts, '<font>' + (bold ? '<b/>' : '') + '<sz val="' + size +
        '"/><color rgb="FF' + color + '"/><name val="Calibri"/></font>');
      const fill = background ? register(fills, '<fill><patternFill patternType="solid"><fgColor rgb="FF' +
        background + '"/><bgColor indexed="64"/></patternFill></fill>') : 0;
      return register(formats, '<xf numFmtId="' + number + '" fontId="' + font + '" fillId="' + fill +
        '" borderId="0" xfId="0" applyNumberFormat="1" applyAlignment="1" applyFont="1" applyFill="1">' +
        '<alignment vertical="center" horizontal="' + align + '" indent="' + (align === 'center' ? 0 : 1) +
        '" wrapText="' + (align === 'left' ? 1 : 0) + '"/></xf>');
    }
    style(null, '1D3552', 11);

    function xml() {
      return '<styleSheet xmlns="' + mainNS + '">' +
        '<numFmts count="1"><numFmt numFmtId="164" formatCode="&quot;Rp&quot;#,##0"/></numFmts>' +
        '<fonts count="' + fonts.length + '">' + fonts.join('') + '</fonts>' +
        '<fills count="' + fills.length + '">' + fills.join('') + '</fills>' +
        '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>' +
        '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>' +
        '<cellXfs count="' + formats.length + '">' + formats.join('') + '</cellXfs>' +
        '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';
    }
    return { style, xml };
  }

  function escapeText(value) {
    return String(value).replace(/[\x00-\x08\x0B\x0C\x0E-\x1F]/g, '')
      .replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;');
  }

  function excelFile(rows, filters, now) {
    const { style, xml } = reportStyles();
    const navy = '102C50', blue = '0B57D0', ink = '1D3552', muted = '52677F';
    const white = 'FFFFFF', green = '126548', red = 'AA3328';
    const letters = 'ABCDEFGHIJK';
    const first = 9, last = first + rows.length - 1;
    const widths = [14, 35, 16, 32, 12, 12, 12, 15, 16, 19, 15];
    const merges = [], lines = [];
    const columns = widths.map((width, i) =>
      '<col min="' + (i + 1) + '" max="' + (i + 1) + '" width="' + width + '" customWidth="1"/>').join('');

    // All names and search terms are text. Only the internally defined totals use formulas.
    function cell(ref, value, format, formula = '') {
      const open = '<c r="' + ref + '" s="' + format + '"';
      if (typeof value !== 'number') {
        return open + ' t="inlineStr"><is><t xml:space="preserve">' + escapeText(value) + '</t></is></c>';
      }
      return open + '>' + (formula ? '<f>' + formula + '</f>' : '') + '<v>' + value + '</v></c>';
    }

    function band(start, end, value, format, formula) {
      merges.push('<mergeCell ref="' + start + ':' + end + '"/>');
      return cell(start, value, format, formula);
    }

    function row(n, height, contents) {
      lines.push('<row r="' + n + '" ht="' + height + '" customHeight="1">' + contents + '</row>');
    }

    const date = new Intl.DateTimeFormat('id-ID', { timeZone, dateStyle: 'long' }).format(now);
    const time = new Intl.DateTimeFormat('id-ID', { timeZone, timeStyle: 'short' }).format(now);
    const scope = [filters.warehouse, filters.category === 'Semua' ? 'Semua kategori' : categoryName(filters.category)];
    if (filters.search) scope.push('Pencarian “' + filters.search + '”');
    const context = scope.join('     /     ');
    const summary = rows.length + ' jenis barang   •   ' + new Set(rows.map(item => item[3])).size + ' gudang';

    row(1, 23, band('A1', 'D1', 'CV DARUL     /     OPERASIONAL GUDANG', style(blue, white, 10, true)) +
      band('E1', 'K1', date + '   •   ' + time + ' WIB', style(blue, white, 10, false, 'right')));
    row(2, 40, band('A2', 'D2', 'Laporan inventaris', style(navy, white, 21, true)) +
      band('E2', 'K2', summary, style(navy, white, 12, true, 'right')));
    row(3, 26 * Math.ceil(context.length / 140), band('A3', 'K3', context, style('EFF4FB', muted, 11)));
    row(4, 6, '');

    const metrics = [
      ['A', 'B', 'Total aset', 'E4EEFF', blue],
      ['C', 'D', 'Kondisi bagus', 'E6F4EA', green],
      ['E', 'F', 'Rusak', 'FCE8E6', red],
      ['G', 'H', 'Terkunci', 'FFF3D6', '855100'],
      ['I', 'K', 'Siap sewa', 'DDF4F2', '00645E'],
    ];
    const labels = [], values = [], totals = [];
    metrics.forEach(([start, end, label, bg, color], i) => {
      const column = letters[i + 4];
      const sum = rows.reduce((total, item) => total + item[i + 4], 0);
      // SUBTOTAL reacts to Excel filters. Cached results keep file previews populated.
      const formula = 'SUBTOTAL(109,' + column + first + ':' + column + last + ')';
      labels.push(band(start + '5', end + '5', label, style(bg, color, 11, true, 'center')));
      values.push(band(start + '6', end + '6', sum, style(bg, color, 19, true, 'center', 3), formula));
      totals.push(cell(column + (last + 1), sum, style(navy, white, 11, true, 'right', 3), start + '6'));
    });
    row(5, 21, labels.join(''));
    row(6, 32, values.join(''));
    row(7, 8, '');
    row(8, 30, headers.map((label, i) => cell(letters[i] + '8', label, style(navy, white, 10, true))).join(''));

    rows.forEach((values, index) => {
      const n = first + index;
      const height = Math.max(29, 16 * Math.ceil(values[1].length / 28), 16 * Math.ceil(values[3].length / 26));
      const bg = index % 2 ? 'F2F6FC' : white;
      row(n, height, values.map((value, i) => {
        const damaged = i === 6 && value > 0;
        const color = damaged ? red : i === 8 ? green : i === 0 ? blue : ink;
        const numeric = typeof value === 'number';
        const format = style(damaged ? 'FFF0ED' : bg, color, 10, damaged || i === 8 || i === 0,
          numeric ? 'right' : 'left', i === 9 ? 164 : numeric ? 3 : 0);
        return cell(letters[i] + n, value, format);
      }).join(''));
    });

    const bottom = last + 1;
    row(bottom, 28, band('A' + bottom, 'D' + bottom, 'Total sesuai filter', style(navy, white, 11, true)) +
      totals.join('') + band('J' + bottom, 'K' + bottom, '', style(navy, white)));
    row(bottom + 1, 26, band('A' + (bottom + 1), 'K' + (bottom + 1),
      'Stok terkunci termasuk dalam kondisi bagus. Siap sewa adalah stok bagus yang belum terkunci.',
      style('EFF4FB', muted)));

    const sheet = '<worksheet xmlns="' + mainNS + '">' +
      '<sheetPr><tabColor rgb="FF0B57D0"/><pageSetUpPr fitToPage="1"/></sheetPr>' +
      '<dimension ref="A1:K' + (bottom + 1) + '"/>' +
      '<sheetViews><sheetView showGridLines="0" zoomScale="85" workbookViewId="0">' +
      '<pane ySplit="8" topLeftCell="A9" activePane="bottomLeft" state="frozen"/>' +
      '<selection pane="bottomLeft" activeCell="A9" sqref="A9"/></sheetView></sheetViews>' +
      '<sheetFormatPr defaultRowHeight="15"/><cols>' + columns + '</cols>' +
      '<sheetData>' + lines.join('') + '</sheetData><autoFilter ref="A8:K' + last + '"/>' +
      '<mergeCells count="' + merges.length + '">' + merges.join('') + '</mergeCells>' +
      '<printOptions horizontalCentered="1"/>' +
      '<pageMargins left="0.3" right="0.3" top="0.4" bottom="0.5" header="0.2" footer="0.25"/>' +
      '<pageSetup paperSize="9" orientation="landscape" fitToWidth="1" fitToHeight="0"/>' +
      '<headerFooter><oddFooter>&amp;LCV Darul    /    Inventaris&amp;RHalaman &amp;P dari &amp;N</oddFooter></headerFooter>' +
      '</worksheet>';
    return workbook(sheet, xml(), bottom + 1);
  }

  function download(format, items, filters) {
    const now = new Date();
    const rows = items.map(toRow);
    const blob = format === 'csv' ? csvFile(rows) : excelFile(rows, filters, now);
    const date = new Intl.DateTimeFormat('sv-SE', { timeZone }).format(now);
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'Inventaris_CV_Darul_' + date + '.' + format;
    document.body.appendChild(link);
    link.click();
    link.remove();
    setTimeout(() => URL.revokeObjectURL(link.href), 30000);
  }

  return { download };
})();
