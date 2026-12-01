--
-- PostgreSQL database dump
--

\restrict jgEMWvQBR83xelsikagSALLTpayGs1dVZVGJl9e4kVBXIi4oWfXcODNlNcfbY3n

-- Dumped from database version 18.6
-- Dumped by pg_dump version 18.6

-- Started on 2026-12-01 14:39:33

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- TOC entry 5136 (class 1262 OID 25912)
-- Name: konveksi; Type: DATABASE; Schema: -; Owner: -
--

CREATE DATABASE konveksi WITH TEMPLATE = template0 ENCODING = 'UTF8' LOCALE_PROVIDER = libc LOCALE = 'English_Indonesia.1252';


\unrestrict jgEMWvQBR83xelsikagSALLTpayGs1dVZVGJl9e4kVBXIi4oWfXcODNlNcfbY3n
\connect konveksi
\restrict jgEMWvQBR83xelsikagSALLTpayGs1dVZVGJl9e4kVBXIi4oWfXcODNlNcfbY3n

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 223 (class 1259 OID 25944)
-- Name: admin; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.admin (
    pegawai_id integer NOT NULL,
    peran character varying(10) DEFAULT 'Admin'::character varying NOT NULL,
    level_akses character varying(20) DEFAULT 'Staf'::character varying NOT NULL,
    CONSTRAINT admin_level_akses_check CHECK (((level_akses)::text = ANY ((ARRAY['Staf'::character varying, 'Supervisor'::character varying])::text[]))),
    CONSTRAINT admin_peran_check CHECK (((peran)::text = 'Admin'::text))
);


--
-- TOC entry 227 (class 1259 OID 25992)
-- Name: barang; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.barang (
    barang_id integer NOT NULL,
    gudang_id integer NOT NULL,
    nama_barang character varying(100) NOT NULL,
    harga numeric(12,2) NOT NULL,
    stok numeric(10,2) DEFAULT 0 NOT NULL,
    satuan character varying(15) DEFAULT 'pcs'::character varying NOT NULL,
    CONSTRAINT barang_harga_check CHECK ((harga >= (0)::numeric)),
    CONSTRAINT barang_stok_check CHECK ((stok >= (0)::numeric))
);


--
-- TOC entry 226 (class 1259 OID 25991)
-- Name: barang_barang_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.barang_barang_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- TOC entry 5137 (class 0 OID 0)
-- Dependencies: 226
-- Name: barang_barang_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.barang_barang_id_seq OWNED BY public.barang.barang_id;


--
-- TOC entry 233 (class 1259 OID 26068)
-- Name: detail_pesanan; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.detail_pesanan (
    detail_id integer NOT NULL,
    pesanan_id integer NOT NULL,
    barang_id integer NOT NULL,
    penjahit_id integer,
    jumlah integer NOT NULL,
    status_pengerjaan character varying(20) DEFAULT 'Belum Dikerjakan'::character varying NOT NULL,
    CONSTRAINT detail_pesanan_jumlah_check CHECK ((jumlah > 0)),
    CONSTRAINT detail_pesanan_status_pengerjaan_check CHECK (((status_pengerjaan)::text = ANY ((ARRAY['Belum Dikerjakan'::character varying, 'Dipotong'::character varying, 'Dijahit'::character varying, 'Finishing'::character varying, 'Selesai'::character varying])::text[])))
);


--
-- TOC entry 232 (class 1259 OID 26067)
-- Name: detail_pesanan_detail_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.detail_pesanan_detail_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- TOC entry 5138 (class 0 OID 0)
-- Dependencies: 232
-- Name: detail_pesanan_detail_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.detail_pesanan_detail_id_seq OWNED BY public.detail_pesanan.detail_id;


--
-- TOC entry 225 (class 1259 OID 25976)
-- Name: gudang; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.gudang (
    pegawai_id integer NOT NULL,
    peran character varying(10) DEFAULT 'Gudang'::character varying NOT NULL,
    lokasi_gudang character varying(50) NOT NULL,
    CONSTRAINT gudang_peran_check CHECK (((peran)::text = 'Gudang'::text))
);


--
-- TOC entry 222 (class 1259 OID 25928)
-- Name: pegawai; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pegawai (
    pegawai_id integer NOT NULL,
    nama_pegawai character varying(100) NOT NULL,
    no_hp character varying(15) NOT NULL,
    peran character varying(10) NOT NULL,
    CONSTRAINT pegawai_no_hp_check CHECK (((no_hp)::text ~ '^(08|628)[0-9]{8,12}$'::text)),
    CONSTRAINT pegawai_peran_check CHECK (((peran)::text = ANY ((ARRAY['Admin'::character varying, 'Penjahit'::character varying, 'Gudang'::character varying])::text[])))
);


--
-- TOC entry 221 (class 1259 OID 25927)
-- Name: pegawai_pegawai_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pegawai_pegawai_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- TOC entry 5139 (class 0 OID 0)
-- Dependencies: 221
-- Name: pegawai_pegawai_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pegawai_pegawai_id_seq OWNED BY public.pegawai.pegawai_id;


--
-- TOC entry 220 (class 1259 OID 25914)
-- Name: pelanggan; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pelanggan (
    pelanggan_id integer NOT NULL,
    nama_pelanggan character varying(100) NOT NULL,
    no_hp character varying(15) NOT NULL,
    alamat character varying(150) NOT NULL,
    CONSTRAINT pelanggan_no_hp_check CHECK (((no_hp)::text ~ '^(08|628)[0-9]{8,12}$'::text))
);


--
-- TOC entry 219 (class 1259 OID 25913)
-- Name: pelanggan_pelanggan_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pelanggan_pelanggan_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- TOC entry 5140 (class 0 OID 0)
-- Dependencies: 219
-- Name: pelanggan_pelanggan_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pelanggan_pelanggan_id_seq OWNED BY public.pelanggan.pelanggan_id;


--
-- TOC entry 231 (class 1259 OID 26038)
-- Name: pembayaran; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pembayaran (
    pembayaran_id integer NOT NULL,
    pesanan_id integer NOT NULL,
    admin_id integer,
    tanggal_bayar date DEFAULT CURRENT_DATE NOT NULL,
    status_pembayaran character varying(12) DEFAULT 'Belum Bayar'::character varying NOT NULL,
    jumlah_pembayaran numeric(12,2) DEFAULT 0 NOT NULL,
    CONSTRAINT ck_status_jumlah CHECK (((((status_pembayaran)::text = 'Belum Bayar'::text) AND (jumlah_pembayaran = (0)::numeric)) OR (((status_pembayaran)::text <> 'Belum Bayar'::text) AND (jumlah_pembayaran > (0)::numeric)))),
    CONSTRAINT pembayaran_jumlah_pembayaran_check CHECK ((jumlah_pembayaran >= (0)::numeric)),
    CONSTRAINT pembayaran_status_pembayaran_check CHECK (((status_pembayaran)::text = ANY ((ARRAY['Belum Bayar'::character varying, 'Uang Muka'::character varying, 'Lunas'::character varying])::text[])))
);


--
-- TOC entry 230 (class 1259 OID 26037)
-- Name: pembayaran_pembayaran_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pembayaran_pembayaran_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- TOC entry 5141 (class 0 OID 0)
-- Dependencies: 230
-- Name: pembayaran_pembayaran_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pembayaran_pembayaran_id_seq OWNED BY public.pembayaran.pembayaran_id;


--
-- TOC entry 224 (class 1259 OID 25961)
-- Name: penjahit; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.penjahit (
    pegawai_id integer NOT NULL,
    peran character varying(10) DEFAULT 'Penjahit'::character varying NOT NULL,
    spesialisasi character varying(50) NOT NULL,
    CONSTRAINT penjahit_peran_check CHECK (((peran)::text = 'Penjahit'::text))
);


--
-- TOC entry 229 (class 1259 OID 26014)
-- Name: pesanan; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pesanan (
    pesanan_id integer NOT NULL,
    pelanggan_id integer NOT NULL,
    admin_id integer,
    tanggal_pesanan date DEFAULT CURRENT_DATE NOT NULL,
    total_harga numeric(12,2) DEFAULT 0 NOT NULL,
    CONSTRAINT pesanan_total_harga_check CHECK ((total_harga >= (0)::numeric))
);


--
-- TOC entry 228 (class 1259 OID 26013)
-- Name: pesanan_pesanan_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pesanan_pesanan_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- TOC entry 5142 (class 0 OID 0)
-- Dependencies: 228
-- Name: pesanan_pesanan_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pesanan_pesanan_id_seq OWNED BY public.pesanan.pesanan_id;


--
-- TOC entry 4899 (class 2604 OID 25995)
-- Name: barang barang_id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.barang ALTER COLUMN barang_id SET DEFAULT nextval('public.barang_barang_id_seq'::regclass);


--
-- TOC entry 4909 (class 2604 OID 26071)
-- Name: detail_pesanan detail_id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detail_pesanan ALTER COLUMN detail_id SET DEFAULT nextval('public.detail_pesanan_detail_id_seq'::regclass);


--
-- TOC entry 4894 (class 2604 OID 25931)
-- Name: pegawai pegawai_id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pegawai ALTER COLUMN pegawai_id SET DEFAULT nextval('public.pegawai_pegawai_id_seq'::regclass);


--
-- TOC entry 4893 (class 2604 OID 25917)
-- Name: pelanggan pelanggan_id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelanggan ALTER COLUMN pelanggan_id SET DEFAULT nextval('public.pelanggan_pelanggan_id_seq'::regclass);


--
-- TOC entry 4905 (class 2604 OID 26041)
-- Name: pembayaran pembayaran_id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembayaran ALTER COLUMN pembayaran_id SET DEFAULT nextval('public.pembayaran_pembayaran_id_seq'::regclass);


--
-- TOC entry 4902 (class 2604 OID 26017)
-- Name: pesanan pesanan_id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pesanan ALTER COLUMN pesanan_id SET DEFAULT nextval('public.pesanan_pesanan_id_seq'::regclass);


--
-- TOC entry 5120 (class 0 OID 25944)
-- Dependencies: 223
-- Data for Name: admin; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.admin (pegawai_id, peran, level_akses) FROM stdin;
1	Admin	Supervisor
2	Admin	Staf
3	Admin	Staf
4	Admin	Staf
5	Admin	Supervisor
\.


--
-- TOC entry 5124 (class 0 OID 25992)
-- Dependencies: 227
-- Data for Name: barang; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.barang (barang_id, gudang_id, nama_barang, harga, stok, satuan) FROM stdin;
1	11	Kain Katun	45000.00	250.00	meter
2	11	Kain Drill	55000.00	180.50	meter
3	12	Benang Jahit Putih	8000.00	120.00	rol
4	13	Kancing Kemeja	500.00	3000.00	pcs
5	13	Resleting	3500.00	800.00	pcs
6	14	Kain Denim	70000.00	150.00	meter
7	15	Label Merek	750.00	2000.00	pcs
\.


--
-- TOC entry 5130 (class 0 OID 26068)
-- Dependencies: 233
-- Data for Name: detail_pesanan; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.detail_pesanan (detail_id, pesanan_id, barang_id, penjahit_id, jumlah, status_pengerjaan) FROM stdin;
1	1	1	6	10	Selesai
2	1	4	6	10	Selesai
4	3	1	8	20	Dijahit
5	3	3	8	4	Dijahit
6	4	1	6	3	Dipotong
7	5	6	9	8	Dijahit
8	5	5	9	8	Dipotong
10	6	7	\N	6	Belum Dikerjakan
3	2	2	7	5	Selesai
9	6	2	10	6	Dijahit
\.


--
-- TOC entry 5122 (class 0 OID 25976)
-- Dependencies: 225
-- Data for Name: gudang; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.gudang (pegawai_id, peran, lokasi_gudang) FROM stdin;
11	Gudang	Gudang Kain
12	Gudang	Gudang Benang
13	Gudang	Gudang Aksesori
14	Gudang	Gudang Kain
15	Gudang	Gudang Pelengkap
\.


--
-- TOC entry 5119 (class 0 OID 25928)
-- Dependencies: 222
-- Data for Name: pegawai; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.pegawai (pegawai_id, nama_pegawai, no_hp, peran) FROM stdin;
1	Andi Wijaya	082111110001	Admin
2	Rina Marlina	082111110002	Admin
3	Joko Susilo	082111110003	Admin
4	Lia Permata	082111110004	Admin
5	Tono Hartono	082111110005	Admin
6	Wati Rahayu	082111110006	Penjahit
7	Yanto Saputra	082111110007	Penjahit
8	Nia Kurnia	082111110008	Penjahit
9	Eko Prasetyo	082111110009	Penjahit
10	Sari Wulandari	082111110010	Penjahit
11	Dedi Kurniawan	082111110011	Gudang
12	Fitri Handayani	082111110012	Gudang
13	Agus Salim	082111110013	Gudang
14	Heni Marlina	082111110014	Gudang
15	Rudi Hermawan	082111110015	Gudang
\.


--
-- TOC entry 5117 (class 0 OID 25914)
-- Dependencies: 220
-- Data for Name: pelanggan; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.pelanggan (pelanggan_id, nama_pelanggan, no_hp, alamat) FROM stdin;
1	Dina Putri	081311110001	Jl. Pajajaran No. 12, Bogor
2	Ardi Pratama	081311110002	Jl. Margonda Raya No. 45, Depok
3	Siti Aisyah	081311110003	Jl. Raya Dramaga No. 7, Bogor
4	Budi Santoso	081311110004	Jl. Sawangan No. 21, Depok
5	Maya Lestari	081311110005	Jl. Ahmad Yani No. 9, Bekasi
\.


--
-- TOC entry 5128 (class 0 OID 26038)
-- Dependencies: 231
-- Data for Name: pembayaran; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.pembayaran (pembayaran_id, pesanan_id, admin_id, tanggal_bayar, status_pembayaran, jumlah_pembayaran) FROM stdin;
1	1	1	2026-02-10	Lunas	1350000.00
2	2	2	2026-02-18	Uang Muka	400000.00
3	3	1	2026-03-03	Lunas	2200000.00
4	4	3	2026-03-12	Belum Bayar	0.00
5	5	2	2026-03-20	Uang Muka	800000.00
6	6	5	2026-04-02	Lunas	990000.00
\.


--
-- TOC entry 5121 (class 0 OID 25961)
-- Dependencies: 224
-- Data for Name: penjahit; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.penjahit (pegawai_id, peran, spesialisasi) FROM stdin;
6	Penjahit	Kemeja
7	Penjahit	Celana
8	Penjahit	Seragam
9	Penjahit	Jaket
10	Penjahit	Gamis
\.


--
-- TOC entry 5126 (class 0 OID 26014)
-- Dependencies: 229
-- Data for Name: pesanan; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.pesanan (pesanan_id, pelanggan_id, admin_id, tanggal_pesanan, total_harga) FROM stdin;
1	1	1	2026-02-10	1350000.00
2	2	2	2026-02-18	825000.00
3	3	1	2026-03-03	2200000.00
4	1	3	2026-03-12	450000.00
5	4	2	2026-03-20	1760000.00
6	5	5	2026-04-02	990000.00
\.


--
-- TOC entry 5143 (class 0 OID 0)
-- Dependencies: 226
-- Name: barang_barang_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.barang_barang_id_seq', 7, true);


--
-- TOC entry 5144 (class 0 OID 0)
-- Dependencies: 232
-- Name: detail_pesanan_detail_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.detail_pesanan_detail_id_seq', 10, true);


--
-- TOC entry 5145 (class 0 OID 0)
-- Dependencies: 221
-- Name: pegawai_pegawai_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.pegawai_pegawai_id_seq', 15, true);


--
-- TOC entry 5146 (class 0 OID 0)
-- Dependencies: 219
-- Name: pelanggan_pelanggan_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.pelanggan_pelanggan_id_seq', 6, true);


--
-- TOC entry 5147 (class 0 OID 0)
-- Dependencies: 230
-- Name: pembayaran_pembayaran_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.pembayaran_pembayaran_id_seq', 6, true);


--
-- TOC entry 5148 (class 0 OID 0)
-- Dependencies: 228
-- Name: pesanan_pesanan_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.pesanan_pesanan_id_seq', 6, true);


--
-- TOC entry 4937 (class 2606 OID 25955)
-- Name: admin admin_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.admin
    ADD CONSTRAINT admin_pkey PRIMARY KEY (pegawai_id);


--
-- TOC entry 4943 (class 2606 OID 26007)
-- Name: barang barang_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.barang
    ADD CONSTRAINT barang_pkey PRIMARY KEY (barang_id);


--
-- TOC entry 4955 (class 2606 OID 26081)
-- Name: detail_pesanan detail_pesanan_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detail_pesanan
    ADD CONSTRAINT detail_pesanan_pkey PRIMARY KEY (detail_id);


--
-- TOC entry 4941 (class 2606 OID 25985)
-- Name: gudang gudang_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gudang
    ADD CONSTRAINT gudang_pkey PRIMARY KEY (pegawai_id);


--
-- TOC entry 4931 (class 2606 OID 25941)
-- Name: pegawai pegawai_no_hp_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pegawai
    ADD CONSTRAINT pegawai_no_hp_key UNIQUE (no_hp);


--
-- TOC entry 4933 (class 2606 OID 25939)
-- Name: pegawai pegawai_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pegawai
    ADD CONSTRAINT pegawai_pkey PRIMARY KEY (pegawai_id);


--
-- TOC entry 4927 (class 2606 OID 25926)
-- Name: pelanggan pelanggan_no_hp_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelanggan
    ADD CONSTRAINT pelanggan_no_hp_key UNIQUE (no_hp);


--
-- TOC entry 4929 (class 2606 OID 25924)
-- Name: pelanggan pelanggan_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelanggan
    ADD CONSTRAINT pelanggan_pkey PRIMARY KEY (pelanggan_id);


--
-- TOC entry 4951 (class 2606 OID 26056)
-- Name: pembayaran pembayaran_pesanan_id_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT pembayaran_pesanan_id_key UNIQUE (pesanan_id);


--
-- TOC entry 4953 (class 2606 OID 26054)
-- Name: pembayaran pembayaran_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT pembayaran_pkey PRIMARY KEY (pembayaran_id);


--
-- TOC entry 4939 (class 2606 OID 25970)
-- Name: penjahit penjahit_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penjahit
    ADD CONSTRAINT penjahit_pkey PRIMARY KEY (pegawai_id);


--
-- TOC entry 4948 (class 2606 OID 26026)
-- Name: pesanan pesanan_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pesanan
    ADD CONSTRAINT pesanan_pkey PRIMARY KEY (pesanan_id);


--
-- TOC entry 4935 (class 2606 OID 25943)
-- Name: pegawai uq_pegawai_peran; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pegawai
    ADD CONSTRAINT uq_pegawai_peran UNIQUE (pegawai_id, peran);


--
-- TOC entry 4944 (class 1259 OID 26101)
-- Name: idx_barang_nama; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_barang_nama ON public.barang USING btree (nama_barang);


--
-- TOC entry 4949 (class 1259 OID 26102)
-- Name: idx_bayar_status; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_bayar_status ON public.pembayaran USING btree (status_pembayaran);


--
-- TOC entry 4956 (class 1259 OID 26100)
-- Name: idx_detail_penjahit; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detail_penjahit ON public.detail_pesanan USING btree (penjahit_id);


--
-- TOC entry 4957 (class 1259 OID 26099)
-- Name: idx_detail_pesanan; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detail_pesanan ON public.detail_pesanan USING btree (pesanan_id);


--
-- TOC entry 4945 (class 1259 OID 26097)
-- Name: idx_pesanan_pelanggan; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_pesanan_pelanggan ON public.pesanan USING btree (pelanggan_id);


--
-- TOC entry 4946 (class 1259 OID 26098)
-- Name: idx_pesanan_tanggal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_pesanan_tanggal ON public.pesanan USING btree (tanggal_pesanan);


--
-- TOC entry 4958 (class 2606 OID 25956)
-- Name: admin fk_admin_pegawai; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.admin
    ADD CONSTRAINT fk_admin_pegawai FOREIGN KEY (pegawai_id, peran) REFERENCES public.pegawai(pegawai_id, peran) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 4961 (class 2606 OID 26008)
-- Name: barang fk_barang_gudang; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.barang
    ADD CONSTRAINT fk_barang_gudang FOREIGN KEY (gudang_id) REFERENCES public.gudang(pegawai_id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4964 (class 2606 OID 26062)
-- Name: pembayaran fk_bayar_admin; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT fk_bayar_admin FOREIGN KEY (admin_id) REFERENCES public.admin(pegawai_id) ON UPDATE CASCADE ON DELETE SET NULL;


--
-- TOC entry 4965 (class 2606 OID 26057)
-- Name: pembayaran fk_bayar_pesanan; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT fk_bayar_pesanan FOREIGN KEY (pesanan_id) REFERENCES public.pesanan(pesanan_id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4966 (class 2606 OID 26087)
-- Name: detail_pesanan fk_detail_barang; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detail_pesanan
    ADD CONSTRAINT fk_detail_barang FOREIGN KEY (barang_id) REFERENCES public.barang(barang_id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4967 (class 2606 OID 26092)
-- Name: detail_pesanan fk_detail_penjahit; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detail_pesanan
    ADD CONSTRAINT fk_detail_penjahit FOREIGN KEY (penjahit_id) REFERENCES public.penjahit(pegawai_id) ON UPDATE CASCADE ON DELETE SET NULL;


--
-- TOC entry 4968 (class 2606 OID 26082)
-- Name: detail_pesanan fk_detail_pesanan; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detail_pesanan
    ADD CONSTRAINT fk_detail_pesanan FOREIGN KEY (pesanan_id) REFERENCES public.pesanan(pesanan_id) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 4960 (class 2606 OID 25986)
-- Name: gudang fk_gudang_pegawai; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gudang
    ADD CONSTRAINT fk_gudang_pegawai FOREIGN KEY (pegawai_id, peran) REFERENCES public.pegawai(pegawai_id, peran) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 4959 (class 2606 OID 25971)
-- Name: penjahit fk_penjahit_pegawai; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penjahit
    ADD CONSTRAINT fk_penjahit_pegawai FOREIGN KEY (pegawai_id, peran) REFERENCES public.pegawai(pegawai_id, peran) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 4962 (class 2606 OID 26032)
-- Name: pesanan fk_pesanan_admin; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pesanan
    ADD CONSTRAINT fk_pesanan_admin FOREIGN KEY (admin_id) REFERENCES public.admin(pegawai_id) ON UPDATE CASCADE ON DELETE SET NULL;


--
-- TOC entry 4963 (class 2606 OID 26027)
-- Name: pesanan fk_pesanan_pelanggan; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pesanan
    ADD CONSTRAINT fk_pesanan_pelanggan FOREIGN KEY (pelanggan_id) REFERENCES public.pelanggan(pelanggan_id) ON UPDATE CASCADE ON DELETE RESTRICT;


-- Completed on 2026-12-01 14:39:33

--
-- PostgreSQL database dump complete
--

\unrestrict jgEMWvQBR83xelsikagSALLTpayGs1dVZVGJl9e4kVBXIi4oWfXcODNlNcfbY3n

