#include <stdio.h>
#include <stdlib.h>
#include <string.h>
#include <time.h>


int main(int argc, char *argv[])
{
	int x;
	int c;
	int l;
	int ch;
	int nf;
	int sc;
	int f[] = {5,35,25,25,40,13,18,10,1,1,2,3,2,1,8,8,5,5,5,48,
		  11,7,7,7,11,1,7,1,2,8,5,1,8,8,8,8,5,1,8,8,2};
	FILE *ifp;
	FILE *ofp;

	l = 0;

	if( argc == 2 ) {
		ifp=fopen(argv[1], "r");
	}
	else
	{
		ifp=fopen("ifile.txt", "r");
	}

	ofp=fopen("ofile.txt", "w");

	if (!(ifp)) {
		printf("Fast end of job\n");
		return(0);
	}
	if (!(ofp)) {
		printf("Fast end of job\n");
		return(0);
	}
	fprintf(ofp, "RPE;NombreC;ApPat;ApMat;Nombre;RFC;CURP;IMSS;ECivil;Sexo;NDepend;CveEscol;CveIdioma;CveTpoContr;FchIngre;FchAntig;DiasNoComp;DiasPJub;CvePstoTit;DescrPstoTit;SalDiario;CompDesemp;TmpoExtConst;JorNoct;SalTot;CveJorParam;OpOtrasComp;CompSeIntegra;CveRamaAct;FchOcupPzaTit;AreaResp;CveSitLab;FchSitLab;FchJub;FchFid;CvePlzaTit;CveUbic;ObligaDeclPat;FchAltaPadron;FchActualReg;Mochila;\n");
	while (ch != EOF) {
		for (nf=0;nf<=40;nf++) {
			for (c=1;c<=f[nf];c++) {
				ch = fgetc(ifp);
				if (ch == EOF) {
					fclose(ifp);
					fclose(ofp);
					return(0);
				}
				putc(ch, ofp);
				if (((nf==20) && (c==9)) || ((nf==21) && (c==5)) || ((nf==22) && (c==5)) || ((nf==23) && (c==5)) || ((nf==24) && (c==9)) || ((nf==26) && (c==5))) {
					sc = '.';
					putc(sc, ofp);
				}
				if (((nf==14) && (c==4)) || ((nf==14) && (c==6)) || ((nf==15) && (c==4)) || ((nf==15) && (c==6)) || ((nf==29) && (c==4)) || ((nf==29) && (c==6))) {
					sc = '/';
					putc(sc, ofp);
				}
				if (((nf==29) && (c==4)) || ((nf==29) && (c==6)) || ((nf==32) && (c==4)) || ((nf==32) && (c==6)) || ((nf==33) && (c==4)) || ((nf==33) && (c==6))) {
					sc = '/';
					putc(sc, ofp);
				}
				if (((nf==34) && (c==4)) || ((nf==34) && (c==6)) || ((nf==38) && (c==4)) || ((nf==38) && (c==6)) || ((nf==39) && (c==4)) || ((nf==39) && (c==6))) {
					sc = '/';
					putc(sc, ofp);
				}
			}
			sc = ';';
			putc(sc, ofp);
		}
		ch = fgetc(ifp);
		if (ch == EOF) {
			fclose(ifp);
			fclose(ofp);
			printf("\n*End of job*");
			return(0);
		}
		putc(ch, ofp);
	}
}
/*--------------------- The Twilight Zone ---------------------*/
