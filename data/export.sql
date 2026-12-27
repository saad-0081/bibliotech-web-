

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
-- Name: adherent; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.adherent (
    id_adherent integer NOT NULL,
    nom character varying(100) NOT NULL,
    prenom character varying(100) NOT NULL,
    email character varying(150) NOT NULL,
    telephone character varying(20),
    date_inscription date DEFAULT CURRENT_DATE NOT NULL,
    statut character varying(20) DEFAULT 'actif'::character varying NOT NULL,
    CONSTRAINT adherent_statut_check CHECK (((statut)::text = ANY ((ARRAY['actif'::character varying, 'suspendu'::character varying])::text[])))
);


--
-- Name: adherent_id_adherent_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.adherent ALTER COLUMN id_adherent ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.adherent_id_adherent_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: categorie; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.categorie (
    id_categorie integer NOT NULL,
    libelle character varying(100) NOT NULL,
    description text
);


--
-- Name: categorie_id_categorie_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.categorie ALTER COLUMN id_categorie ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.categorie_id_categorie_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: ouvrage; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.ouvrage (
    id_ouvrage integer NOT NULL,
    titre character varying(200) NOT NULL,
    auteur character varying(150) NOT NULL,
    isbn character varying(20) NOT NULL,
    annee_publication smallint,
    nb_exemplaires integer DEFAULT 1 NOT NULL,
    CONSTRAINT ouvrage_nb_exemplaires_check CHECK ((nb_exemplaires >= 0))
);


--
-- Name: ouvrage_categorie; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.ouvrage_categorie (
    id_ouvrage integer NOT NULL,
    id_categorie integer NOT NULL
);


--
-- Name: ouvrage_id_ouvrage_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.ouvrage ALTER COLUMN id_ouvrage ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.ouvrage_id_ouvrage_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: pret; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pret (
    id_pret integer NOT NULL,
    date_sortie date DEFAULT CURRENT_DATE NOT NULL,
    date_retour_prevue date NOT NULL,
    date_retour_reelle date,
    id_adherent integer NOT NULL,
    id_ouvrage integer NOT NULL,
    CONSTRAINT pret_check CHECK ((date_retour_prevue >= date_sortie)),
    CONSTRAINT pret_check1 CHECK (((date_retour_reelle IS NULL) OR (date_retour_reelle >= date_sortie)))
);


--
-- Name: pret_id_pret_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.pret ALTER COLUMN id_pret ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.pret_id_pret_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: utilisateur; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.utilisateur (
    id_utilisateur integer NOT NULL,
    nom character varying(100) NOT NULL,
    email character varying(150) NOT NULL,
    mot_de_passe character varying(255) NOT NULL,
    role character varying(20) NOT NULL,
    CONSTRAINT utilisateur_role_check CHECK (((role)::text = ANY ((ARRAY['bibliothecaire'::character varying, 'responsable'::character varying])::text[])))
);


--
-- Name: utilisateur_id_utilisateur_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.utilisateur ALTER COLUMN id_utilisateur ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.utilisateur_id_utilisateur_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Data for Name: adherent; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.adherent (id_adherent, nom, prenom, email, telephone, date_inscription, statut) FROM stdin;
21	Alaoui	Yassine	yassine@example.com	0600000001	2026-12-24	actif
22	Benali	Sara	sara@example.com	0600000002	2026-12-24	actif
23	Amrani	Omar	omar@example.com	0600000003	2026-12-24	actif
24	Idrissi	Salma	salma@example.com	0600000004	2026-12-24	actif
25	Bennani	Adam	adam@example.com	0600000005	2026-12-24	actif
26	Tazi	Imane	imane@example.com	0600000006	2026-12-24	actif
27	Fassi	Hamza	hamza@example.com	0600000007	2026-12-24	actif
28	Rami	Aya	aya@example.com	0600000008	2026-12-24	actif
29	Naciri	Mehdi	mehdi@example.com	0600000009	2026-12-24	actif
30	Ziani	Lina	lina@example.com	0600000010	2026-12-24	actif
\.


--
-- Data for Name: categorie; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.categorie (id_categorie, libelle, description) FROM stdin;
1	Roman	Romans et fiction
2	Informatique	Programmation et technologie
3	Science	Livres scientifiques
4	Theatre	Pieces de theatre
5	Poesie	Recueils de poesie
16	Classique	Ouvrages classiques
\.


--
-- Data for Name: ouvrage; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.ouvrage (id_ouvrage, titre, auteur, isbn, annee_publication, nb_exemplaires) FROM stdin;
47	Le Petit Prince	Saint-Exupery	TEST001	1943	5
48	Les Miserables	Victor Hugo	TEST002	1862	4
49	Germinal	Emile Zola	TEST003	1885	3
50	L Etranger	Albert Camus	TEST004	1942	5
51	La Peste	Albert Camus	TEST005	1947	3
52	Candide	Voltaire	TEST006	1759	4
53	Notre-Dame de Paris	Victor Hugo	TEST007	1831	3
54	Le Cid	Pierre Corneille	TEST008	1637	2
55	Tartuffe	Moliere	TEST009	1669	4
56	Le Malade imaginaire	Moliere	TEST010	1673	3
57	Madame Bovary	Gustave Flaubert	TEST011	1857	2
58	Bel-Ami	Guy de Maupassant	TEST012	1885	3
59	Le Horla	Guy de Maupassant	TEST013	1887	4
60	Antigone	Jean Anouilh	TEST014	1944	5
61	La Boite a merveilles	Ahmed Sefrioui	TEST015	1954	6
62	1984	George Orwell	TEST016	1949	3
63	L Alchimiste	Paulo Coelho	TEST017	1988	4
64	Les Fleurs du mal	Charles Baudelaire	TEST018	1857	2
65	SQL pour debutants	Auteur fictif	TEST019	2024	5
66	Apprendre Python	Auteur fictif	TEST020	2025	4
\.


--
-- Data for Name: ouvrage_categorie; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.ouvrage_categorie (id_ouvrage, id_categorie) FROM stdin;
47	1
48	1
49	1
50	1
51	1
53	1
57	1
58	1
59	1
61	1
62	1
63	1
65	2
66	2
54	4
55	4
56	4
60	4
64	5
47	16
48	16
52	16
\.


--
-- Data for Name: pret; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.pret (id_pret, date_sortie, date_retour_prevue, date_retour_reelle, id_adherent, id_ouvrage) FROM stdin;
2	2026-11-03	2026-11-17	2026-11-12	23	59
3	2026-12-05	2026-12-19	\N	30	56
4	2026-12-02	2026-12-16	2026-12-12	27	53
5	2026-12-04	2026-12-18	\N	29	55
6	2026-11-02	2026-11-16	\N	22	58
7	2026-11-04	2026-11-18	\N	24	60
8	2026-12-01	2026-12-15	\N	21	47
10	2026-12-01	2026-12-15	2026-12-10	26	52
12	2026-12-02	2026-12-16	\N	22	48
13	2026-12-03	2026-12-17	\N	28	54
14	2026-12-05	2026-12-19	\N	25	51
15	2026-12-04	2026-12-18	\N	24	50
17	2026-12-25	2027-01-08	2026-12-25	21	47
18	2026-12-25	2027-01-08	2026-12-25	28	59
9	2026-12-03	2026-12-17	2026-12-25	23	49
19	2026-12-08	2026-12-22	2026-12-25	23	47
11	2026-11-05	2026-11-19	2026-12-25	25	61
16	2026-12-25	2027-01-08	2026-12-25	21	47
1	2026-11-01	2026-11-15	2026-12-25	21	57
20	2026-12-25	2027-01-08	2026-12-25	21	47
\.


--
-- Data for Name: utilisateur; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.utilisateur (id_utilisateur, nom, email, mot_de_passe, role) FROM stdin;
1	Bibliothecaire Test	bibliothecaire@test.local	$2y$10$gfiuKG2nQx0MtOMlYE/NkO9R8Bdw3BG.MxLzuCmIBY8DK1Ttvlhpa	bibliothecaire
2	Responsable Test	test@example.com	$2y$10$gfiuKG2nQx0MtOMlYE/NkO9R8Bdw3BG.MxLzuCmIBY8DK1Ttvlhpa	responsable
\.


--
-- Name: adherent_id_adherent_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.adherent_id_adherent_seq', 30, true);


--
-- Name: categorie_id_categorie_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.categorie_id_categorie_seq', 16, true);


--
-- Name: ouvrage_id_ouvrage_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.ouvrage_id_ouvrage_seq', 66, true);


--
-- Name: pret_id_pret_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.pret_id_pret_seq', 20, true);


--
-- Name: utilisateur_id_utilisateur_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.utilisateur_id_utilisateur_seq', 2, true);


--
-- Name: adherent adherent_email_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.adherent
    ADD CONSTRAINT adherent_email_key UNIQUE (email);


--
-- Name: adherent adherent_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.adherent
    ADD CONSTRAINT adherent_pkey PRIMARY KEY (id_adherent);


--
-- Name: categorie categorie_libelle_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categorie
    ADD CONSTRAINT categorie_libelle_key UNIQUE (libelle);


--
-- Name: categorie categorie_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categorie
    ADD CONSTRAINT categorie_pkey PRIMARY KEY (id_categorie);


--
-- Name: ouvrage_categorie ouvrage_categorie_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ouvrage_categorie
    ADD CONSTRAINT ouvrage_categorie_pkey PRIMARY KEY (id_ouvrage, id_categorie);


--
-- Name: ouvrage ouvrage_isbn_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ouvrage
    ADD CONSTRAINT ouvrage_isbn_key UNIQUE (isbn);


--
-- Name: ouvrage ouvrage_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ouvrage
    ADD CONSTRAINT ouvrage_pkey PRIMARY KEY (id_ouvrage);


--
-- Name: pret pret_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pret
    ADD CONSTRAINT pret_pkey PRIMARY KEY (id_pret);


--
-- Name: utilisateur utilisateur_email_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.utilisateur
    ADD CONSTRAINT utilisateur_email_key UNIQUE (email);


--
-- Name: utilisateur utilisateur_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.utilisateur
    ADD CONSTRAINT utilisateur_pkey PRIMARY KEY (id_utilisateur);


--
-- Name: ouvrage_categorie ouvrage_categorie_id_categorie_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ouvrage_categorie
    ADD CONSTRAINT ouvrage_categorie_id_categorie_fkey FOREIGN KEY (id_categorie) REFERENCES public.categorie(id_categorie) ON DELETE CASCADE;


--
-- Name: ouvrage_categorie ouvrage_categorie_id_ouvrage_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ouvrage_categorie
    ADD CONSTRAINT ouvrage_categorie_id_ouvrage_fkey FOREIGN KEY (id_ouvrage) REFERENCES public.ouvrage(id_ouvrage) ON DELETE CASCADE;


--
-- Name: pret pret_id_adherent_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pret
    ADD CONSTRAINT pret_id_adherent_fkey FOREIGN KEY (id_adherent) REFERENCES public.adherent(id_adherent) ON DELETE RESTRICT;


--
-- Name: pret pret_id_ouvrage_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pret
    ADD CONSTRAINT pret_id_ouvrage_fkey FOREIGN KEY (id_ouvrage) REFERENCES public.ouvrage(id_ouvrage) ON DELETE RESTRICT;


--
-- PostgreSQL database dump complete
--

