#!/usr/bin/env node

// CODIGO GERAR-PDF.CJS
const puppeteer = require('puppeteer');
const path = require('path');
const fs = require('fs');
const os = require('os');

const [
    dirCmd,
    destinoPDF,
    urlBuscada,
    formatoPagina = 'A4',
    margemTopo = '10mm',
    margemDireita = '10mm',
    margemBaixo = '10mm',
    margemEsquerda = '10mm',
    orientacao = 'portrait' // ou 'landscape'
] = process.argv.slice(2);

console.log(`Variáveis passadas:`, [dirCmd, destinoPDF, urlBuscada, formatoPagina,
    margemTopo, margemDireita, margemBaixo, margemEsquerda, orientacao]);

// Validação mínima
if (!urlBuscada || !destinoPDF) {
    console.error('Uso: node gerar-pdf.cjs <url> <destino> [formatoPagina] [margens...] [orientacao]');
    process.exit(1);
}

(async () => {
    let browser;

    try{
        console.log(`🌐 A partir da URL: ${urlBuscada}`);
        console.log(`📄 Gerando PDF para: ${destinoPDF}`);
        console.log('👤 UID:', process.getuid());
        console.log('📂 Working Dir:', process.cwd());

        // '/usr/bin/google-chrome'
        //
        const browser = await puppeteer.launch({
            //executablePath: '/usr/bin/google-chrome',
            executablePath: '/home/lucasdev/.cache/puppeteer/chrome/linux-138.0.7204.168/chrome-linux64/chrome',
            headless: 'new',
            args: [
                '--no-sandbox',
                '--disable-setuid-sandbox',
                '--disable-crash-reporter',
                '--disable-gpu',
                '--disable-dev-shm-usage',
                '--disable-software-rasterizer',
                '--no-zygote',
                '--single-process'
            ]
        });

        const page = await browser.newPage();

        console.log(`📄 Gerando PDF de: ${urlBuscada}`);

        await page.goto(urlBuscada, {
            waitUntil: 'networkidle0',
            timeout: 30000
        });

        await page.pdf({
            path: destinoPDF,
            format: formatoPagina || 'A4',
            landscape: orientacao === 'landscape',
            printBackground: true,
            margin: {
                top: margemTopo  || '10mm',
                right: margemDireita  || '10mm',
                bottom: margemBaixo  || '10mm',
                left: margemEsquerda || '10mm',
            }
        });

        console.log(`✅ PDF gerado em: ${destinoPDF}`);

        await browser.close();

    } catch (err) {
        console.error('❌ Erro ao gerar PDF:', err);
        process.exit(1);
    } finally {
        if (browser) await browser.close();
    }
})();
