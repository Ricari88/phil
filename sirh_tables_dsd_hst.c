#include <stdio.h>
#include <stdlib.h>
#include <string.h>
#include <time.h>
#define MAX_LINE_LENGTH 1000


int main(int argc, char *argv[]) {
	FILE *ifp;
	FILE *ofp;
//   char    line[MAX_LINE_LENGTH];
   char line[20];
   int i;

	if( argc == 2 ) {
		ifp=fopen(argv[1], "r");
	}
	else {
		ifp=fopen("/tmp/isirhtotext.txt", "r");
	}

	ofp=fopen("/tmp/osirhtotext.txt", "w");

	if (!(ifp)) {
		printf("Fast end of job\n");
		return(0);
	}
	if (!(ofp)) {
		printf("Fast end of job\n");
		return(0);
	}

   while(fgets(line, MAX_LINE_LENGTH, ifp)) {
//      if (fscanf(ifp, " %6[^|]|%d", line, &i) == 2) {
//      }
      printf(line);
//				if (ch == EOF) {
//					fclose(ifp);
//					fclose(ofp);
//					return(0);
//				}
   }
   /*
			sc = ';';
			putc(sc, ofp);
		ch = fgetc(ifp);
		if (ch == EOF) {
			fclose(ifp);
			fclose(ofp);
			printf("\n*End of job*");
			return(0);
		}
   */

      fclose(ifp);
      return 0;
}
/*--------------------- The Twilight Zone ---------------------*/
