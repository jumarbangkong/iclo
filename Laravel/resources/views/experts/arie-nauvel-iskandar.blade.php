@extends('layouts.app')

@section('title', 'Arie Nauvel Iskandar - Senior Adviser ICLO')
@section('meta_description', 'Arie Nauvel Iskandar is a public affairs and stakeholder engagement professional with over 25 years of experience in Indonesia.')

@section('content')
<div class="expert-profile-container">
    <div class="expert-sidebar">
        <div class="expert-photo-wrapper">
            <img src="{{ asset('images/arie.jpg') }}" alt="Arie Nauvel Iskandar">
        </div>
        <a href="{{ route('about') }}" class="back-link">&lt; @if(app()->getLocale() === 'id') Kembali @else Back @endif</a>
    </div>
    
    <div class="expert-main-content">
        <h1>Arie Nauvel Iskandar</h1>
        <div class="expert-role">@if(app()->getLocale() === 'id') Penasihat Senior @else Senior Adviser @endif</div>
        
        <div class="expert-section">
            <p>
                @if(app()->getLocale() === 'id')
                Arie Nauvel Iskandar adalah seorang profesional di bidang hubungan publik (public affairs) dan pelibatan pemangku kepentingan (stakeholder engagement) dengan pengalaman lebih dari 25 tahun di Indonesia, yang mencakup sektor minyak dan gas, pertambangan, perkebunan, sumber daya alam, dan pemerintahan. Pengalaman profesionalnya meliputi perannya sebagai staf ahli Sekretaris Jenderal Kementerian Perindustrian Republik Indonesia, dengan memberikan masukan terkait isu-isu kelembagaan, kebijakan, dan perindustrian.
                @else
                Arie Nauvel Iskandar is a public affairs and stakeholder engagement professional with over 25 years of experience in Indonesia, spanning the oil and gas, mining, plantation, natural resources, and government sectors. His professional experience includes serving as an expert advisor to the Secretary General of the Ministry of Industry of the Republic of Indonesia, providing insights on institutional, policy, and industry-related matters.
                @endif
            </p>
            <p style="margin-top: 15px;">
                @if(app()->getLocale() === 'id')
                Beliau memiliki keahlian luas dalam menavigasi lanskap regulasi, sosial-politik, dan keberlanjutan yang kompleks, serta menerjemahkannya menjadi pendekatan strategis yang memperkuat hubungan kelembagaan, mendorong kolaborasi multipihak, dan mendukung bisnis yang bertanggung jawab serta pembangunan daerah. Bidang keahliannya mencakup hubungan pemerintahan, pelibatan pemangku kepentingan, komunikasi strategis, hubungan masyarakat, dan manajemen krisis, dengan keterlibatan profesional di seluruh Indonesia, dari Aceh hingga Papua.
                @else
                He brings extensive expertise in navigating complex regulatory, socio-political, and sustainability landscapes, translating them into strategic approaches that strengthen institutional relationships, foster multi-stakeholder collaboration, and support responsible business and regional development. His areas of experience include government relations, stakeholder engagement, strategic communications, community relations, and crisis management, with professional involvement across Indonesia, from Aceh to Papua.
                @endif
            </p>
            <p style="margin-top: 15px;">
                @if(app()->getLocale() === 'id')
                Di luar pengalaman industri dan pemerintahan, beliau juga terlibat dalam berbagai inisiatif terkait pertanian berkelanjutan, keanekaragaman hayati laut, serta pembangunan berbasis masyarakat, dengan mendorong kolaborasi antara pelaku usaha, instansi pemerintah, universitas, lembaga riset, dan masyarakat lokal untuk memajukan keberlanjutan lingkungan dan peluang ekonomi yang inklusif.
                @else
                Beyond his industry and government experience, he has also been involved in initiatives related to sustainable farming, marine biodiversity, and community-based development, promoting collaboration among businesses, government institutions, universities, research organisations, and local communities to advance environmental sustainability and inclusive economic opportunities.
                @endif
            </p>
            <p style="margin-top: 15px;">
                @if(app()->getLocale() === 'id')
                Beliau merupakan Pendiri dan Ketua Indonesia Public Affairs Community (IPAC), serta mantan Ketua Asosiasi Kakao Indonesia (ASKINDO). Beliau juga aktif sebagai pembicara dan kontributor dalam berbagai diskusi mengenai hubungan publik, dinamika sosial-politik, ESG, pembangunan berkelanjutan, manajemen pemangku kepentingan, dan komunikasi krisis.
                @else
                He is the Founder and Chairman of the Indonesia Public Affairs Community (IPAC), and a former Chairman of the Indonesian Cocoa Association. He is also an active speaker and contributor to discussions on public affairs, socio-political dynamics, ESG, sustainable development, stakeholder management, and crisis communication.
                @endif
            </p>
            <p style="margin-top: 15px;">
                @if(app()->getLocale() === 'id')
                Dengan pemahaman yang kuat terhadap lanskap kelembagaan, industri, dan regional Indonesia, beliau berfokus menjembatani kepentingan industri, pemerintah, dan masyarakat guna membangun kemitraan strategis serta memajukan pembangunan daerah yang terintegrasi, bertanggung jawab, dan berkelanjutan.
                @else
                With a strong understanding of Indonesia's institutional, industrial, and regional landscapes, he focuses on bridging the interests of industry, government, and communities to develop strategic partnerships and advance integrated, responsible, and sustainable regional development.
                @endif
            </p>
        </div>
    </div>
</div>
@endsection
