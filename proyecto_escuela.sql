--
-- PostgreSQL database dump
--

\restrict lVSxfaxZCXUBJGZwBbvNmBk6CxDjxFo0xMfycA8txp4NNb4JSDCrblpScmohFEO

-- Dumped from database version 15.14 (Debian 15.14-0+deb12u1)
-- Dumped by pg_dump version 15.14 (Debian 15.14-0+deb12u1)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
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
-- Name: aula; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.aula (
    id_aula integer NOT NULL,
    capacidad character varying(20) NOT NULL,
    estado character varying(20)
);


ALTER TABLE public.aula OWNER TO postgres;

--
-- Name: aula_id_aula_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.aula_id_aula_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.aula_id_aula_seq OWNER TO postgres;

--
-- Name: aula_id_aula_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.aula_id_aula_seq OWNED BY public.aula.id_aula;


--
-- Name: persona; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.persona (
    ci integer NOT NULL,
    nombres character varying(30) NOT NULL,
    ap_paterno character varying(20) NOT NULL,
    ap_materno character varying(20) NOT NULL
);


ALTER TABLE public.persona OWNER TO postgres;

--
-- Name: docente; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.docente (
    id_docente integer NOT NULL,
    telefono_docente character varying(20),
    fecha_ingreso date,
    sueldo integer,
    id_materia integer
)
INHERITS (public.persona);


ALTER TABLE public.docente OWNER TO postgres;

--
-- Name: docente_id_docente_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.docente_id_docente_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.docente_id_docente_seq OWNER TO postgres;

--
-- Name: docente_id_docente_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.docente_id_docente_seq OWNED BY public.docente.id_docente;


--
-- Name: estudiante; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.estudiante (
    id_estudiante integer NOT NULL,
    rude character varying(30) NOT NULL,
    grado character varying(20) NOT NULL,
    id_padre integer
)
INHERITS (public.persona);


ALTER TABLE public.estudiante OWNER TO postgres;

--
-- Name: estudiante_id_estudiante_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.estudiante_id_estudiante_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.estudiante_id_estudiante_seq OWNER TO postgres;

--
-- Name: estudiante_id_estudiante_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.estudiante_id_estudiante_seq OWNED BY public.estudiante.id_estudiante;


--
-- Name: estudiante_materia; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.estudiante_materia (
    id_est_mat integer NOT NULL,
    id_estudiante integer,
    id_materia integer
);


ALTER TABLE public.estudiante_materia OWNER TO postgres;

--
-- Name: estudiante_materia_id_est_mat_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.estudiante_materia_id_est_mat_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.estudiante_materia_id_est_mat_seq OWNER TO postgres;

--
-- Name: estudiante_materia_id_est_mat_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.estudiante_materia_id_est_mat_seq OWNED BY public.estudiante_materia.id_est_mat;


--
-- Name: horario; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.horario (
    id_horario integer NOT NULL,
    turno character varying(10),
    id_aula integer
);


ALTER TABLE public.horario OWNER TO postgres;

--
-- Name: horario_id_horario_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.horario_id_horario_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.horario_id_horario_seq OWNER TO postgres;

--
-- Name: horario_id_horario_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.horario_id_horario_seq OWNED BY public.horario.id_horario;


--
-- Name: materia; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.materia (
    id_materia integer NOT NULL,
    nombre_materia character varying(20) NOT NULL,
    area character varying(30)
);


ALTER TABLE public.materia OWNER TO postgres;

--
-- Name: materia_aula; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.materia_aula (
    id_mat_aula integer NOT NULL,
    id_materia integer,
    id_aula integer
);


ALTER TABLE public.materia_aula OWNER TO postgres;

--
-- Name: materia_aula_id_mat_aula_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.materia_aula_id_mat_aula_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.materia_aula_id_mat_aula_seq OWNER TO postgres;

--
-- Name: materia_aula_id_mat_aula_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.materia_aula_id_mat_aula_seq OWNED BY public.materia_aula.id_mat_aula;


--
-- Name: materia_id_materia_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.materia_id_materia_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.materia_id_materia_seq OWNER TO postgres;

--
-- Name: materia_id_materia_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.materia_id_materia_seq OWNED BY public.materia.id_materia;


--
-- Name: padre; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.padre (
    id_padre integer NOT NULL,
    direccion character varying(100),
    celular character varying(15)
)
INHERITS (public.persona);


ALTER TABLE public.padre OWNER TO postgres;

--
-- Name: padre_id_padre_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.padre_id_padre_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.padre_id_padre_seq OWNER TO postgres;

--
-- Name: padre_id_padre_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.padre_id_padre_seq OWNED BY public.padre.id_padre;


--
-- Name: aula id_aula; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.aula ALTER COLUMN id_aula SET DEFAULT nextval('public.aula_id_aula_seq'::regclass);


--
-- Name: docente id_docente; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.docente ALTER COLUMN id_docente SET DEFAULT nextval('public.docente_id_docente_seq'::regclass);


--
-- Name: estudiante id_estudiante; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estudiante ALTER COLUMN id_estudiante SET DEFAULT nextval('public.estudiante_id_estudiante_seq'::regclass);


--
-- Name: estudiante_materia id_est_mat; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estudiante_materia ALTER COLUMN id_est_mat SET DEFAULT nextval('public.estudiante_materia_id_est_mat_seq'::regclass);


--
-- Name: horario id_horario; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.horario ALTER COLUMN id_horario SET DEFAULT nextval('public.horario_id_horario_seq'::regclass);


--
-- Name: materia id_materia; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.materia ALTER COLUMN id_materia SET DEFAULT nextval('public.materia_id_materia_seq'::regclass);


--
-- Name: materia_aula id_mat_aula; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.materia_aula ALTER COLUMN id_mat_aula SET DEFAULT nextval('public.materia_aula_id_mat_aula_seq'::regclass);


--
-- Name: padre id_padre; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.padre ALTER COLUMN id_padre SET DEFAULT nextval('public.padre_id_padre_seq'::regclass);


--
-- Data for Name: aula; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.aula (id_aula, capacidad, estado) FROM stdin;
1	20	Libre
2	25	Ocupado
3	30	Libre
4	25	Ocupado
5	30	Libre
6	20	Ocupado
8	30	Libre
9	20	Ocupado
10	25	Libre
11	30	Ocupado
12	20	Libre
13	25	Ocupado
14	30	Libre
15	20	Libre
16	25	Libre
17	30	Ocupado
18	20	Ocupado
19	25	Libre
20	30	Libre
7	25	Ocupado
22	20	Libre
23	50	Ocupado
\.


--
-- Data for Name: docente; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.docente (ci, nombres, ap_paterno, ap_materno, id_docente, telefono_docente, fecha_ingreso, sueldo, id_materia) FROM stdin;
3000002	Rosa	Condori	Quispe	2	70111112	2019-03-12	3200	1
3000003	Luis	Quispe	Laura	3	70111113	2017-04-15	4000	2
3000004	María	Mamani	Apaza	4	70111114	2020-05-10	3700	2
3000005	José	Choque	Condori	5	70111115	2016-01-20	4200	3
3000006	Elena	Laura	Flores	6	70111116	2018-08-25	3900	3
3000007	David	Huanca	Callisaya	7	70111117	2017-09-01	4100	4
3000008	Silvia	Flores	Condori	8	70111118	2020-11-13	3600	4
3000009	Pablo	Condori	Huanca	9	70111119	2019-07-05	3800	5
3000010	Lucía	Mamani	Laura	10	70111120	2021-03-18	3500	5
3000011	Hernán	Quenta	Flores	11	70111121	2015-06-23	4500	6
3000012	Carmen	Laura	Apaza	12	70111122	2018-04-10	3700	6
3000013	Julio	Choque	Mamani	13	70111123	2019-10-22	3400	7
3000014	Nancy	Huanca	Condori	14	70111124	2020-09-14	3300	7
3000015	Rodrigo	Flores	Apaza	15	70111125	2017-11-19	3600	8
3000016	Adriana	Mamani	Quispe	16	70111126	2018-05-30	3500	8
3000017	Fabián	Quispe	Laura	17	70111127	2016-07-25	4200	9
3000018	Tatiana	Condori	Flores	18	70111128	2019-12-01	3900	9
3000019	Gabriel	Huanca	Choque	19	70111129	2015-02-28	4400	10
3000020	Daniela	Laura	Mamani	20	70111130	2020-08-07	3600	10
3000021	Jorge	Condori	Flores	21	70111131	2021-01-16	3700	1
3000022	Beatriz	Mamani	Laura	22	70111132	2018-03-05	3800	2
3000023	Raul	Choque	Apaza	23	70111133	2019-10-09	3400	3
3000024	Sandra	Huanca	Flores	24	70111134	2020-06-18	4000	4
3000025	Oscar	Laura	Condori	25	70111135	2016-09-30	4300	5
3000026	Nadia	Quispe	Mamani	26	70111136	2017-05-02	4100	6
3000027	Kevin	Condori	Flores	27	70111137	2019-07-19	3900	7
3000028	Carla	Apaza	Choque	28	70111138	2021-02-12	3500	8
3000029	Sergio	Huanca	Mamani	29	70111139	2018-11-21	3700	9
3000030	Patricia	Flores	Quenta	30	70111140	2020-04-17	3600	10
3000001	Carlos	Flores	Mamani	1	70111333	2018-02-10	3500	2
\.


--
-- Data for Name: estudiante; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.estudiante (ci, nombres, ap_paterno, ap_materno, id_estudiante, rude, grado, id_padre) FROM stdin;
2000002	Luis	Mamani	Flores	2	RUDE002	3°B	1
2000004	María	Quispe	Laura	4	RUDE004	4°B	2
2000005	Pedro	Choque	Condori	5	RUDE005	1°B	3
2000006	Javier	Huanca	Callisaya	6	RUDE006	5°A	4
2000007	Rosa	Huanca	Callisaya	7	RUDE007	6°B	4
2000008	Lucía	Apaza	Quenta	8	RUDE008	3°A	5
2000009	Martha	Flores	Choque	9	RUDE009	2°B	6
2000010	Sandra	Laura	Huanca	10	RUDE010	1°A	7
2000011	Diego	Laura	Huanca	11	RUDE011	2°A	7
2000012	Pablo	Mendoza	Mamani	12	RUDE012	5°A	8
2000013	Carmen	Condori	Flores	13	RUDE013	4°A	9
2000014	Elena	Quenta	Laura	14	RUDE014	6°B	10
2000015	Felipe	Quenta	Laura	15	RUDE015	2°B	10
2000016	Lidia	Apaza	Mamani	16	RUDE016	3°A	11
2000017	Hernán	Flores	Condori	17	RUDE017	1°B	12
2000018	Jhon	Choque	Quispe	18	RUDE018	4°B	13
2000019	Carla	Choque	Quispe	19	RUDE019	2°A	13
2000020	Diana	Huanca	Flores	20	RUDE020	5°A	14
2000021	Oscar	Laura	Apaza	21	RUDE021	1°A	15
2000022	Nadia	Quispe	Condori	22	RUDE022	3°A	16
2000023	Raul	Quispe	Condori	23	RUDE023	5°A	16
2000024	Tania	Mamani	Choque	24	RUDE024	6°A	17
2000025	Brayan	Flores	Laura	25	RUDE025	4°A	18
2000026	Esteban	Flores	Laura	26	RUDE026	2°A	18
2000027	Adriana	Apaza	Huanca	27	RUDE027	3°B	19
2000028	Valeria	Condori	Quispe	28	RUDE028	1°A	20
2000029	Kevin	Laura	Mamani	29	RUDE029	5°A	21
2000030	Daniel	Laura	Mamani	30	RUDE030	6°A	21
2000031	Fernanda	Quispe	Flores	31	RUDE031	2°B	22
2000032	Alexis	Mamani	Laura	32	RUDE032	4°A	23
2000033	Julieta	Huanca	Condori	33	RUDE033	1°B	24
2000034	Matías	Apaza	Choque	34	RUDE034	6°A	25
2000035	René	Flores	Mamani	35	RUDE035	3°B	26
2000036	Andrea	Laura	Quenta	36	RUDE036	1°A	27
2000037	Gabriel	Condori	Huanca	37	RUDE037	2°B	28
2000038	Verónica	Quispe	Flores	38	RUDE038	4°A	29
2000039	Hugo	Choque	Laura	39	RUDE039	5°A	30
2000040	Silvia	Choque	Laura	40	RUDE040	6°A	30
2000041	Angela	Mamani	Huanca	41	RUDE041	3°B	31
2000042	Rodrigo	Apaza	Condori	42	RUDE042	2°A	32
2000043	Tatiana	Flores	Quenta	43	RUDE043	5°B	33
2000044	Mauricio	Laura	Mamani	44	RUDE044	1°A	34
2000045	Josué	Huanca	Flores	45	RUDE045	4°A	35
2000046	Pamela	Condori	Apaza	46	RUDE046	3°B	36
2000047	Ernesto	Choque	Quispe	47	RUDE047	1°A	37
2000048	Claudia	Mamani	Flores	48	RUDE048	2°A	38
2000049	César	Laura	Condori	49	RUDE049	4°B	39
2000050	Lucero	Huanca	Apaza	50	RUDE050	5°A	40
2000003	Carlos	Quispe	Laura	3	RUDE003	2°A	2
1234565	gfdsdfgcv	gfhhgfewfdg	fdghhgfrefg	53	234565432	3°B	\N
34324	ghjfgh	fghfdcghj	gfhjfghj	54	2345632	1°A	4
123432	jhgfhjiu	yfghuytfghj	uytfghjuytfdg	55	hjuytfhjk	3°C	4
12345	jgfghjk	gghjkgfggh	jkjgjk	56	gfhj	2°A	4
\.


--
-- Data for Name: estudiante_materia; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.estudiante_materia (id_est_mat, id_estudiante, id_materia) FROM stdin;
7	3	1
8	3	2
9	3	5
13	5	1
14	5	5
15	6	3
16	6	4
17	6	10
18	7	2
19	7	9
20	8	1
21	8	3
22	8	10
23	9	4
24	9	5
25	10	1
26	10	2
27	10	8
28	11	5
29	11	6
30	11	9
31	12	3
32	12	10
33	13	1
34	13	7
35	14	4
36	14	6
37	14	9
38	15	1
39	15	5
40	16	2
41	16	10
42	17	1
43	17	3
44	18	7
45	18	8
46	19	1
47	19	9
48	20	5
49	20	10
50	21	2
51	21	3
52	21	4
53	22	1
54	22	6
55	23	5
56	23	9
57	24	1
58	24	10
59	25	2
60	25	3
61	26	3
62	26	4
63	26	5
64	27	6
65	27	7
66	28	8
67	28	10
68	29	1
69	29	2
70	30	5
71	30	6
72	31	1
73	31	3
74	31	9
75	32	2
76	32	8
77	33	4
78	33	5
79	34	1
80	34	6
81	35	2
82	35	10
83	36	7
84	36	8
85	37	1
86	37	3
87	38	5
88	38	9
89	39	2
90	39	4
91	40	1
92	40	6
93	40	10
97	2	1
98	2	9
99	4	1
100	4	4
101	4	7
102	2	5
103	2	6
\.


--
-- Data for Name: horario; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.horario (id_horario, turno, id_aula) FROM stdin;
1	Mañana	1
2	Tarde	2
3	Mañana	3
4	Tarde	4
5	Mañana	5
7	Mañana	7
8	Tarde	8
9	Mañana	9
10	Tarde	10
11	Mañana	11
12	Tarde	12
13	Mañana	13
14	Tarde	14
15	Mañana	15
16	Tarde	16
17	Mañana	17
18	Tarde	18
19	Mañana	19
20	Tarde	20
21	Mañana	1
22	Tarde	2
23	Mañana	3
24	Tarde	4
25	Mañana	5
26	Tarde	6
27	Mañana	7
28	Tarde	8
29	Mañana	9
30	Tarde	10
6	Tarde	10
\.


--
-- Data for Name: materia; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.materia (id_materia, nombre_materia, area) FROM stdin;
1	Matemáticas	Ciencias Exactas
2	Lenguaje	Ciencias Sociales
3	Física	Ciencias Exactas
4	Química	Ciencias Exactas
5	Biología	Ciencias Naturales
6	Historia	Ciencias Sociales
7	Geografía	Ciencias Sociales
8	Inglés	Idiomas
9	Educación Física	Educación y Deportes
10	Informática	Tecnología
\.


--
-- Data for Name: materia_aula; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.materia_aula (id_mat_aula, id_materia, id_aula) FROM stdin;
1	1	1
2	1	2
3	2	3
4	2	4
5	3	5
6	3	6
7	4	7
8	4	8
9	5	9
10	5	10
11	6	11
12	6	12
13	7	13
14	7	14
15	8	15
16	8	16
17	9	17
18	9	18
19	10	19
20	10	20
21	1	5
22	2	6
23	3	7
24	4	8
25	5	9
26	6	10
27	7	11
28	8	12
29	9	13
30	10	14
31	2	22
32	5	22
33	3	22
34	4	22
\.


--
-- Data for Name: padre; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.padre (ci, nombres, ap_paterno, ap_materno, id_padre, direccion, celular) FROM stdin;
1000003	Luis	Choque	Condori	3	Av. Ballivián #67	70123458
1000004	Mario	Huanca	Callisaya	4	Calle Junín #10	70123459
1000005	Juan	Apaza	Quenta	5	Zona Villa Fátima	70123460
1000006	Rodolfo	Flores	Choque	6	Av. Landaeta #123	70123461
1000008	Ernesto	Mendoza	Mamani	8	Av. Busch #200	70123463
1000009	Hugo	Condori	Flores	9	Zona Miraflores	70123464
1000010	Pablo	Quenta	Laura	10	Av. Perú #300	70123465
1000011	Andrés	Apaza	Mamani	11	Calle Colon #55	70123466
1000012	Ricardo	Flores	Condori	12	Av. 6 de Marzo #78	70123467
1000013	Jorge	Choque	Quispe	13	Zona Villa Adela	70123468
1000014	Germán	Huanca	Flores	14	Calle Sagárnaga #32	70123469
1000015	Roberto	Laura	Apaza	15	Av. América #99	70123470
1000016	Julio	Quispe	Condori	16	Zona Central	70123471
1000017	Sergio	Mamani	Choque	17	Av. Panamericana #88	70123472
1000018	Miguel	Flores	Laura	18	Calle Murillo #77	70123473
1000019	Nelson	Apaza	Huanca	19	Av. Arce #45	70123474
1000020	Rafael	Condori	Quispe	20	Zona San Pedro	70123475
1000021	Oscar	Laura	Mamani	21	Av. 16 de Julio #300	70123476
1000022	Victor	Quispe	Flores	22	Calle Villarroel #66	70123477
1000023	Daniel	Mamani	Laura	23	Zona Alto Lima	70123478
1000024	Gonzalo	Huanca	Condori	24	Av. Camacho #111	70123479
1000025	Efrain	Apaza	Choque	25	Calle Pando #50	70123480
1000026	Henry	Flores	Mamani	26	Zona Santiago II	70123481
1000027	Wilson	Laura	Quenta	27	Av. Buenos Aires #44	70123482
1000028	Fidel	Condori	Huanca	28	Calle Ballivián #99	70123483
1000029	Alex	Quispe	Flores	29	Zona Pampahasi	70123484
1000030	Raul	Choque	Laura	30	Av. Mariscal #70	70123485
1000031	Hernán	Mamani	Huanca	31	Calle Jaén #15	70123486
1000032	Oscar	Apaza	Condori	32	Zona Villa Copacabana	70123487
1000033	Edgar	Flores	Quenta	33	Av. Montes #32	70123488
1000034	Carlos	Laura	Mamani	34	Zona Obrajes	70123489
1000035	Jhonny	Huanca	Flores	35	Av. Naciones Unidas #55	70123490
1000036	Rubén	Condori	Apaza	36	Zona Kupini	70123491
1000037	Arturo	Choque	Quispe	37	Av. Uyustus #99	70123492
1000038	Mauricio	Mamani	Flores	38	Zona Max Paredes	70123493
1000039	Gerson	Laura	Condori	39	Calle Tumusla #22	70123494
1000040	Iván	Huanca	Apaza	40	Zona Villa Esperanza	70123495
1000002	José	Quispe	Laura	2	Calle Sucre #45	70123457
1000001	Carlos	Mamani	Floress	1	Av. Bolívar #123	70123456
1000007	David	Lauraa	Huanca	7	Calle Illampu #45	70123462
\.


--
-- Data for Name: persona; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.persona (ci, nombres, ap_paterno, ap_materno) FROM stdin;
\.


--
-- Name: aula_id_aula_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.aula_id_aula_seq', 23, true);


--
-- Name: docente_id_docente_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.docente_id_docente_seq', 33, true);


--
-- Name: estudiante_id_estudiante_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.estudiante_id_estudiante_seq', 56, true);


--
-- Name: estudiante_materia_id_est_mat_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.estudiante_materia_id_est_mat_seq', 103, true);


--
-- Name: horario_id_horario_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.horario_id_horario_seq', 31, true);


--
-- Name: materia_aula_id_mat_aula_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.materia_aula_id_mat_aula_seq', 35, true);


--
-- Name: materia_id_materia_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.materia_id_materia_seq', 13, true);


--
-- Name: padre_id_padre_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.padre_id_padre_seq', 45, true);


--
-- Name: aula aula_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.aula
    ADD CONSTRAINT aula_pkey PRIMARY KEY (id_aula);


--
-- Name: docente docente_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.docente
    ADD CONSTRAINT docente_pkey PRIMARY KEY (id_docente);


--
-- Name: estudiante_materia estudiante_materia_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estudiante_materia
    ADD CONSTRAINT estudiante_materia_pkey PRIMARY KEY (id_est_mat);


--
-- Name: estudiante estudiante_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estudiante
    ADD CONSTRAINT estudiante_pkey PRIMARY KEY (id_estudiante);


--
-- Name: estudiante estudiante_rude_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estudiante
    ADD CONSTRAINT estudiante_rude_key UNIQUE (rude);


--
-- Name: horario horario_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.horario
    ADD CONSTRAINT horario_pkey PRIMARY KEY (id_horario);


--
-- Name: materia_aula materia_aula_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.materia_aula
    ADD CONSTRAINT materia_aula_pkey PRIMARY KEY (id_mat_aula);


--
-- Name: materia materia_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.materia
    ADD CONSTRAINT materia_pkey PRIMARY KEY (id_materia);


--
-- Name: padre padre_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.padre
    ADD CONSTRAINT padre_pkey PRIMARY KEY (id_padre);


--
-- Name: persona persona_ci_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.persona
    ADD CONSTRAINT persona_ci_key UNIQUE (ci);


--
-- Name: docente docente_id_materia_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.docente
    ADD CONSTRAINT docente_id_materia_fkey FOREIGN KEY (id_materia) REFERENCES public.materia(id_materia) ON DELETE SET NULL;


--
-- Name: estudiante estudiante_id_padre_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estudiante
    ADD CONSTRAINT estudiante_id_padre_fkey FOREIGN KEY (id_padre) REFERENCES public.padre(id_padre) ON DELETE SET NULL;


--
-- Name: estudiante_materia estudiante_materia_id_estudiante_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estudiante_materia
    ADD CONSTRAINT estudiante_materia_id_estudiante_fkey FOREIGN KEY (id_estudiante) REFERENCES public.estudiante(id_estudiante) ON DELETE CASCADE;


--
-- Name: estudiante_materia estudiante_materia_id_materia_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estudiante_materia
    ADD CONSTRAINT estudiante_materia_id_materia_fkey FOREIGN KEY (id_materia) REFERENCES public.materia(id_materia);


--
-- Name: horario horario_id_aula_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.horario
    ADD CONSTRAINT horario_id_aula_fkey FOREIGN KEY (id_aula) REFERENCES public.aula(id_aula);


--
-- Name: materia_aula materia_aula_id_aula_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.materia_aula
    ADD CONSTRAINT materia_aula_id_aula_fkey FOREIGN KEY (id_aula) REFERENCES public.aula(id_aula);


--
-- Name: materia_aula materia_aula_id_materia_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.materia_aula
    ADD CONSTRAINT materia_aula_id_materia_fkey FOREIGN KEY (id_materia) REFERENCES public.materia(id_materia) ON DELETE CASCADE;


--
-- PostgreSQL database dump complete
--

\unrestrict lVSxfaxZCXUBJGZwBbvNmBk6CxDjxFo0xMfycA8txp4NNb4JSDCrblpScmohFEO

