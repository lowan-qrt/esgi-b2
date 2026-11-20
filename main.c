#include <stdio.h>
#include <stdlib.h>

int main(void)
{
    /*
     * EXERCICE 1 : ligne par ligne
     * Ouvrir data.txt, affichez chaque ligne avec fgets, comptez-les, fermez le fichier.
     */
    // FILE *file = fopen("text.txt", "r");
    // if (file == NULL)
    // {
    //     printf("Erreur lors de l'ouverture du fichier.\n");
    //     return EXIT_FAILURE;
    // }
    //
    // char ligne[256];
    // while (fgets(ligne, sizeof(ligne), file) != NULL) printf("%s", ligne);
    //
    // if (ferror(file)) printf("Error lors de la fermeture du fichier.\n");
    //
    // fclose(file);

    /*
     * EXERCICE 2 : écrire
     * Créer result.txt, demandez un nom et un âge, écrivez Nom: ALice, Age: 22
     */
    // FILE *file = fopen("result.txt", "w");
    // if (file == NULL)
    // {
    //     printf("Erreur lors de l'ouverture du fichier.\n");
    //     return EXIT_FAILURE;
    // }
    //
    // char input[256];
    // printf("Saisissez une entrée : \n");
    // scanf(&input);
    //
    // if (fgets(input, sizeof(input), stdin) == NULL)
    // {
    //     printf("Erreur lors de la lecture.\n");
    //     fclose(file);
    //     return EXIT_FAILURE;
    // }
    //
    // fputs(input, file);
    // fclose(file);

    /*
     * EXERCICE 3 : fscanf
     * Lisez des entrées Alice 22, Bob 19, Eve 42 dans une boucle
     */
    FILE *file = fopen("people.txt", "r");
    if (file == NULL)
    {printf("Erreur lors de l'ouverture du fichier.\n");return EXIT_FAILURE;
    }

    char nom[64];
    int age;
    int count = 0;

    while (fscanf(file, "%63s %d", nom, &age) == 2)
    {
        printf("Nom: %s, Age: %d\n", nom, age);
        count++;
    }

    printf("%d personne(s) lue(s).\n", count);
    fclose(file);



    /*
     * EXERCICE 4 : erreurs
     * Lisez avec fgetc et signalez la fin (feof) ou une erreur (ferror), puis clezarerr
     */

    FILE *file = fopen("people.txt", "r");
    if (file == NULL)
    {
        printf("Erreur lors de l'ouverture du fichier.\n");
        return EXIT_FAILURE;
    }

    int c;
        while ((c = fgetc(file)) != EOF) putchar(c);

    if (feof(file)) printf("Fin du fichier atteinte.\n");
    else if (ferror(file)) printf("Erreur de lecture.\n");

    clearerr(file);
    printf("Après clearerr : feof=%d, ferror=%d\n", feof(file) != 0, ferror(file) != 0);

    fclose(file);

    return EXIT_SUCCESS;
}
